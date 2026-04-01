<x-app-layout>
    <div class="container-fluid px-4">
        <h1 class="mt-4">API Key</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">admin</li>
            <li class="breadcrumb-item active">api-key</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <i class="fas fa-table me-1"></i>
                    API Key List
                </div>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>API Name</th>
                            <th>API Key</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>API Name</th>
                            <th>API Key</th>
                        </tr>
                    </tfoot>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
