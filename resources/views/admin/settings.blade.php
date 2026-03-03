@extends('admin.maindesign')

@section('content')
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">System Settings</h4>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('settings.update') }}">
                        @csrf
                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input type="text" name="site_name" class="form-control" id="site_name" value="{{ $settings['site_name'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="site_email">Site Email</label>
                            <input type="email" name="site_email" class="form-control" id="site_email" value="{{ $settings['site_email'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="notification_email">Notification Email</label>
                            <input type="email" name="notification_email" class="form-control" id="notification_email" value="{{ $settings['notification_email'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="site_logo">Site Logo URL</label>
                            <input type="text" name="site_logo" class="form-control" id="site_logo" value="{{ $settings['site_logo'] ?? '' }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
