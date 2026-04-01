<x-app-layout>
    <div class="container-fluid px-4">
        <h1 class="mt-4">User Pricing</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">admin</li>
            <li class="breadcrumb-item active">user-pricing</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <i class="fas fa-table me-1"></i>
                    All User Pricing List
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('user-pricing.update', $pricing->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="by_role" class="form-label">User Role</label>
                        <input type="text" name="by_role" id="by_role" value="{{ $pricing->by_role }}"
                            class="form-control" disabled readonly>
                    </div>
                    <div class="row">
                        <strong class="mb-1">Pricing</strong>
                        @foreach ($pricing->pricing as $key => $value)
                            <div class="col-12 col-md-6 mb-3">
                                <label for="{{ $key }}" class="form-label">{{ $key }}</label>
                                <input type="text" name="{{ $key }}" id="{{ $key }}"
                                    value="{{ $value }}" class="form-control">
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary w-100" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
