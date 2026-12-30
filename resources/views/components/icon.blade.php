@props(['name', 'size' => 20])
{!! str_replace('<svg', '<svg aria-hidden="true" class="'.e($attributes->get('class')).'"', preg_replace(['/width="\d+"/', '/height="\d+"/'], ['width="'.(int) $size.'"', 'height="'.(int) $size.'"'], file_get_contents(resource_path("icons/{$name}.svg")), 1)) !!}
