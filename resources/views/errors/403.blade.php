@include('errors.layout', ['title' => 'You cannot do this', 'text' => $exception->getMessage() ?: 'Only some people in the team can do this.'])
