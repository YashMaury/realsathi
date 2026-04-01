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
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Role Name</th>
                            <th>Pricing</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Role Name</th>
                            <th>Pricing</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($pricings as $item)
                            <tr>
                                <td>{{ $item->by_role }}</td>
                                <td>
                                    @foreach ($item->pricing as $key => $value)
                                        <div>{{ $key }}: {{ $value }}</div>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ route('user-pricing.edit', $item->id) }}" class="btn btn-primary">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
