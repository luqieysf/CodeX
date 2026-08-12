<?php
namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;


class CyberController extends Controller
{
    // Show homepage (now login page)
    public function index()
    {
        // Clear any existing session
        session()->forget(['cyber_user_id', 'neural_imprint_id']);
        return view('homepage');
    }
    
    // Authenticate with handle (cyber_nickname) + hashed neural passkey.
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('login', [
            'cyber_nickname' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $user = CyberUser::with('crewMember')
            ->where('cyber_nickname', $validated['cyber_nickname'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('cyber_nickname'))
                ->withErrors(['cyber_nickname' => 'Invalid credentials — neural imprint not found.'], 'login')
                ->with('error', 'Authentication failed. Verify your handle and passkey.');
        }

        session(['cyber_user_id' => $user->id]);

        $redirectTo = $user->crewMember ? route('dashboard') : route('team.assign');

        return redirect($redirectTo)
            ->with('success', 'Neural imprint authenticated — welcome back, '.$user->cyber_nickname.'.');
    }

    // Register a new operative with a hashed neural passkey, then auto-authenticate.
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('register', [
            'real_name' => 'required|string|max:255',
            'cyber_nickname' => 'required|string|max:255|unique:cyber_users,cyber_nickname',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = CyberUser::create([
            'real_name' => $validated['real_name'],
            'cyber_nickname' => $validated['cyber_nickname'],
            'password' => Hash::make($validated['password']),
        ]);

        session(['cyber_user_id' => $user->id]);

        return redirect()->route('team.assign')
            ->with('success', 'Neural imprint registered. Choose your role, operative.');
    }

    // Show team assignment page (protected)
    public function teamAssign()
    {
        $userId = session('cyber_user_id');
        
        if (!$userId) {
            return redirect()->route('home')->with('error', 'Please authenticate first.');
        }
        
        $user = CyberUser::find($userId);
        $teams = Team::with(['members.user'])->where('status', 'active')->get();
        
        return view('teamAssign', compact('user', 'teams'));
    }
    
    // Main dashboard page (after team assignment)
    public function dashboard()
    {
        $userId = session('cyber_user_id');
        
        if (!$userId) {
            return redirect()->route('home')->with('error', 'Please authenticate first.');
        }
        
        $user = CyberUser::with(['crewMember.team'])->find($userId);
        
        // Check if user has already chosen a role
        if (!$user->crewMember) {
            return redirect()->route('team.assign')->with('info', 'Please choose your role first.');
        }
        
        // Calculate access level
        $accessLevel = $this->getAccessLevel($user->crewMember->role ?? 'unassigned');

        $activities = Activity::where('team_id', $user->crewMember->team_id)
            ->latest()->limit(8)->get();

        return view('dashboard', compact('user', 'accessLevel', 'activities'));
    }
    
    public function testProfile()
    {
        return response()->json([
            'message' => 'Test successful',
            'timestamp' => now(),
            'session_user_id' => session('cyber_user_id')
        ]);
    }

    // Get user profile data for popup
    public function getProfile(Request $request) // Remove ": JsonResponse"
    {
        try {
            $userId = session('cyber_user_id');
            
            if (!$userId) {
                return response()->json(['error' => 'Not authenticated'], 401);
            }
            
            $user = CyberUser::with(['crewMember.team'])->find($userId);
            
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            
            $profileData = [
                'real_name' => $user->real_name,
                'cyber_nickname' => $user->cyber_nickname,
                'role' => $user->crewMember ? ucfirst($user->crewMember->role) : 'Unassigned',
                'team' => $user->crewMember && $user->crewMember->team 
                    ? $user->crewMember->team->name . ' [' . $user->crewMember->team->tag . ']'
                    : 'No Team',
                'skills' => $user->crewMember
                    ? (is_array($user->crewMember->skills)
                        ? $user->crewMember->skills
                        : json_decode($user->crewMember->skills, true))
                    : [],
                'joined_at' => ($user->crewMember && $user->crewMember->joined_at)
                    ? $user->crewMember->joined_at->format('Y-m-d')
                    : 'N/A',
                'status' => 'Active',
                'access_level' => $this->getAccessLevel($user->crewMember->role ?? 'unassigned'),
            ];
            
            return response()->json($profileData);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function profileData()
    {
        $userId = session('cyber_user_id');
        
        if (!$userId) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }
        
        $user = CyberUser::with(['crewMember.team'])->find($userId);
        
        return response()->json([
            'real_name' => $user->real_name,
            'cyber_nickname' => $user->cyber_nickname,
            'role' => $user->crewMember ? $user->crewMember->role : 'Unassigned',
            'team' => $user->crewMember && $user->crewMember->team 
                ? $user->crewMember->team->name 
                : 'No Team',
        ]);
    }

    private function getAccessLevel($role): string
    {
        $levels = [
            'leader' => 'ALPHA',
            'hacker' => 'BETA',
            'strategist' => 'GAMMA',
            'enforcer' => 'DELTA',
            'scout' => 'EPSILON',
            'fixer' => 'ZETA',
            'unassigned' => 'OMEGA'
        ];
        
        return $levels[$role] ?? 'OMEGA';
    }
    
    // Assign role and team
    public function assignRole(Request $request)
    {
        $userId = session('cyber_user_id');
        
        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Session expired. Please login again.'
            ], 401);
        }
        
        $request->validate([
            'role' => 'required|in:leader,strategist,scout,hacker,enforcer,fixer',
            'team_id' => 'nullable|exists:teams,id',
            'team_name' => 'nullable|required_if:role,leader|string|max:100',
            'team_tag' => 'nullable|required_if:role,leader|string|max:10|unique:teams,tag',
            'team_motto' => 'nullable|string|max:255',
        ]);

        $user = CyberUser::find($userId);

        // Create team if leader
        if ($request->role === 'leader') {
            $team = Team::create([
                'name' => $request->team_name,
                'tag' => $request->team_tag,
                'motto' => $request->team_motto,
                'leader_id' => $user->id,
                'status' => 'active'
            ]);
            $teamId = $team->id;
        } else {
            $teamId = $request->team_id;
        }

        // Create crew member
        CrewMember::create([
            'user_id' => $user->id,
            'team_id' => $teamId,
            'role' => $request->role,
            'joined_at' => now(),
            'skills' => $this->getDefaultSkills($request->role)
        ]);

        Activity::record(
            $request->role === 'leader' ? 'team.created' : 'member.joined',
            $request->role === 'leader'
                ? 'formed crew '.$request->team_name.' ['.$request->team_tag.']'
                : 'enlisted as '.$request->role
        );
        
        // Return JSON for AJAX
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => $request->role === 'leader' 
                    ? 'Team created! You are now the leader.' 
                    : 'Joined team successfully!',
                'redirect' => route('dashboard')
            ]);
        }
        
        return redirect()->route('dashboard')->with('success', 
            $request->role === 'leader' 
                ? 'Team created! You are now the leader.' 
                : 'Joined team successfully!');
    }
    
    private function getDefaultSkills($role): array
    {
        $skills = [
            'leader' => ['Command', 'Strategy', 'Diplomacy'],
            'strategist' => ['Planning', 'Analysis', 'Tactics'],
            'scout' => ['Stealth', 'Recon', 'Survival'],
            'hacker' => ['Coding', 'System', 'Encryption'],
            'enforcer' => ['Combat', 'Security', 'Intimidation'],
            'fixer' => ['Negotiation', 'Logistics', 'Finance'],
        ];
        
        return $skills[$role] ?? [];
    }
    
    // Logout method
    public function logout()
    {
        session()->forget(['cyber_user_id', 'neural_imprint_id']);
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    public function fetchProfile(Request $request)
    {
        $userId = session('cyber_user_id');
        
        if (!$userId) {
            return response()->json(['error' => 'Not logged in'], 401);
        }
        
        $user = CyberUser::with(['crewMember.team'])->find($userId);
        
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'real_name' => $user->real_name,
                'cyber_nickname' => $user->cyber_nickname,
                'role' => $user->crewMember ? $user->crewMember->role : 'None',
                'team' => $user->crewMember && $user->crewMember->team 
                    ? $user->crewMember->team->name 
                    : 'No Team',
                'test' => 'Working!'
            ]
        ]);
    }
}