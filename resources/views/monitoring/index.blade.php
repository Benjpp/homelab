@extends('app')

@section('content')
@can('monitoring.index')

<div class="banner bg-light border-bottom text-white p-2 rounded-0 mb-0">
    <div class="container">
        <ul class="nav nav-pills gap-3 list-unstyled" id="activeUsersTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link custom-tab rounded-0 active" id="active-users-tab" data-bs-toggle="tab" data-bs-target="#active-users-tab-pane" type="button" 
                    role="tab" aria-controls="user-tab-pane" aria-selected="true">
                    <i class="fa-solid fa-user-check me-2"></i> Active users
                </button>
            </li>
        </ul>
    </div>
</div>

<!-- Contents -->
<div class="container">
    <div class="tab-content" id="activeUsersContent">
        <div class="tab-pane fade show active" id="active-users-tab-pane" role="tabpanel" aria-labelledby="active-users-tab" tabindex="0">
            @include('monitoring.partials.active-users')
        </div>
    </div>
</div>

@endcan
@endsection
