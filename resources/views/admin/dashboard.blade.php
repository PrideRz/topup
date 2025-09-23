@extends('admin.layouts.app')
@section('content')
<div class="p-4">
    <div class="bg-white p-4 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-900">Halo, Admin</h2>
        </div>

        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="align-middle inline-block min-w-full">
                    <div class="shadow overflow-hidden">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Edit Modal
    const editButtons = document.querySelectorAll('.edit-button');
    const editModalForm = document.getElementById('edit-nominal-form');
    const editLabel = document.getElementById('edit-label');
    const editAmount = document.getElementById('edit-amount');
    const editPrice = document.getElementById('edit-price');
    const editBadge = document.getElementById('edit-badge');

    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const label = this.dataset.label;
            const amount = this.dataset.amount;
            const price = this.dataset.price;
            const badge = this.dataset.badge;

            let url = "{{ route('admin.nominals.update', ':id') }}";
            url = url.replace(':id', id);
            
            editModalForm.setAttribute('action', url);
            editLabel.value = label;
            editAmount.value = amount;
            editPrice.value = price;
            editBadge.value = badge;
        });
    });

    // Delete Modal
    const deleteButtons = document.querySelectorAll('.delete-button');
    const deleteModalForm = document.getElementById('delete-nominal-form');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            let url = "{{ route('admin.nominals.destroy', ':id') }}";
            url = url.replace(':id', id);
            deleteModalForm.setAttribute('action', url);
        });
    });
});
</script>
@endsection
