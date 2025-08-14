@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Assign Permissions to Role</h2>

        <form method="POST" action="{{ route('permissions.store') }}">
            @csrf

            <div class="form-group mb-3">
                <label>Select Role:</label>
                <select disabled class="form-control" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ @$selectedRole && @$selectedRole->id == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>

                <input type="hidden" name="role_id" value="{{ $selectedRole->id }}" />
                <br>
                @if (@$selectedRole)
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Module</th>
                                <th>
                                    All
                                </th>
                                <th>Create</th>
                                <th>View</th>
                                <th>Update</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modules as $index => $module)
                                <tr>
                                    <td>{{ $module->name }}</td>
                                    <td>
                                        <input type="checkbox" class="select-all-module" data-module="{{ $index }}">
                                    </td>
                                    @foreach (['create', 'view', 'update', 'delete'] as $action)
                                        @php
                                            $perm = strtolower($module->slug) . '_' . $action;

                                            try {
                                                $hasPermission = $selectedRole->hasPermissionTo($perm);
                                            } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
                                                $hasPermission = false;
                                            }
                                        @endphp
                                        <td>
                                            <input type="checkbox" class="permission-checkbox module-{{ $index }}"
                                                name="permissions[]" data="{{ $hasPermission ? 'asa' : 's' }}"
                                                value="{{ $perm }}" {{ $hasPermission ? 'checked' : '' }}>
                                        </td>
                                    @endforeach

                                    {{-- Module-wise Select All checkbox --}}

                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <button class="btn btn-primary">Save Permissions</button>
                @endif
        </form>
    </div>

    <script>
        // When per-module "All" is clicked
        $('.select-all-module').on('change', function() {
            let moduleIndex = $(this).data('module');
            $('.module-' + moduleIndex).prop('checked', $(this).prop('checked'));
        });

        // If any individual checkbox in a module is unchecked → uncheck "All"
        $('.permission-checkbox').on('change', function() {
            let classList = $(this).attr('class').split(/\s+/);
            let moduleClass = classList.find(cls => cls.startsWith('module-'));
            let moduleIndex = moduleClass.split('-')[1];

            let allChecked = $('.' + moduleClass).length === $('.' + moduleClass + ':checked').length;
            $('input.select-all-module[data-module="' + moduleIndex + '"]').prop('checked', allChecked);
        });

        // Pre-check module-wise "All" boxes on page load if all are selected
        $('.select-all-module').each(function() {
            let moduleIndex = $(this).data('module');
            let total = $('.module-' + moduleIndex).length;
            let checked = $('.module-' + moduleIndex + ':checked').length;
            if (total === checked) {
                $(this).prop('checked', true);
            }
        });
    </script>


@endsection
