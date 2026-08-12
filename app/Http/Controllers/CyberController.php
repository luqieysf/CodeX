<?php
namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\CyberUser;
use App\Models\CrewMember;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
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
    
    // Login method (using real_name as username, cyber_nickname as password)
    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'real_name' => 'required|string|max:255',
                'cyber_nickname' => 'required|string|max:255',
            ]);
            
            // Find user by real_name AND cyber_nickname (both must match)
            $user = CyberUser::with('crewMember')->where('real_name', $validated['real_name'])
                ->where('cyber_nickname', $validated['cyber_nickname'])
                ->first();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid credentials. Neural imprint not found.'
                ], 401);
            }
            
            // Store user ID in session
            session(['cyber_user_id' => $user->id]);
            
            // If user has a neural imprint, store that too
            if ($user->neural_imprint_id) {
                session(['neural_imprint_id' => $user->neural_imprint_id]);
            }
            
            // Check if user already has a role
            $redirectTo = $user->crewMember ? route('dashboard') : route('team.assign');
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'cyber_nickname' => $user->cyber_nickname,
                    'user_id' => $user->id,
                    'has_role' => $user->crewMember ? true : false
                ],
                'redirect' => $redirectTo,
                'message' => 'Neural imprint authenticated successfully'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'validation_error',
                'errors' => $e->errors(),
                'message' => 'Please check your input data'
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Login failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'System error. Please try again.'
            ], 500);
        }
    }
    
    // Register method (now only creates NEW users)
    public function register(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'real_name' => 'required|string|max:255',
                'cyber_nickname' => 'required|string|max:255|unique:cyber_users,cyber_nickname',
            ]);
            
            // Check if user already exists with same real_name OR cyber_nickname
            $existingUser = CyberUser::where('real_name', $validated['real_name'])
                ->orWhere('cyber_nickname', $validated['cyber_nickname'])
                ->first();
            
            if ($existingUser) {
                return response()->json([
                    'status' => 'already_exists',
                    'data' => [
                        'real_name' => $existingUser->real_name,
                        'cyber_nickname' => $existingUser->cyber_nickname,
                        'created_at' => $existingUser->created_at->format('Y-m-d H:i:s'),
                    ],
                    'message' => 'This identity already exists in the database'
                ]);
            }
            
            // Create new CyberUser
            $cyberUser = CyberUser::create([
                'real_name' => $validated['real_name'],
                'cyber_nickname' => $validated['cyber_nickname'],
            ]);
            
            // Generate access code for neural imprint
            $accessCode = $this->generateAccessCode();
            
            // Store user ID in session (auto-login after registration)
            session(['cyber_user_id' => $cyberUser->id]);
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'real_name' => $cyberUser->real_name,
                    'cyber_nickname' => $cyberUser->cyber_nickname,
                    'access_code' => $accessCode,
                    'user_id' => $cyberUser->id,
                ],
                'redirect' => route('team.assign'), // Redirect to team assign after successful registration
                'message' => 'Neural imprint registered successfully'
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'validation_error',
                'errors' => $e->errors(),
                'message' => 'Please check your input data'
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Registration failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'System error. Please try again.'
            ], 500);
        }
    }
    
    private function generateAccessCode(): string
    {
        $part1 = strtoupper(bin2hex(random_bytes(2)));
        $part2 = strtoupper(bin2hex(random_bytes(2)));
        return "CYBER-{$part1}-{$part2}";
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
        
        return view('dashboard', compact('user', 'accessLevel'));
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
        ]);
        
        $user = CyberUser::find($userId);
        
        // Create team if leader
        if ($request->role === 'leader') {
            $team = Team::create([
                'name' => $request->team_name,
                'tag' => $request->team_tag,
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