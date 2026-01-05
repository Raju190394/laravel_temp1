<x-app-layout>
    <x-slot name="header">
        <div class="able-header-banner">
            <div class="z-10 relative max-w-xl">
                <h1 class="text-3xl font-black mb-4">Explore Products Catalog</h1>
                <p class="text-blue-50 opacity-90 text-sm mb-6 leading-relaxed">
                    Welcome back, {{ Auth::user()->name }}! Manage your products, check statistics and inventory updates in the brand new Able Pro interface.
                </p>
                <button id="createNewProduct" class="bg-white text-[#4680ff] px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-blue-50 transition-all shadow-xl shadow-blue-900/10">
                    Add New Product
                </button>
            </div>
            <!-- Decorative Rocket (Vector placeholder for the 3D rocket in image) -->
            <div class="absolute right-12 top-1/2 -translate-y-1/2 opacity-20 lg:opacity-100 transition-all">
                <svg width="200" height="200" viewBox="0 0 24 24" fill="none" class="text-white">
                    <path d="M12 2L4.5 20.29L5.21 21L12 18L18.79 21L19.5 20.29L12 2Z" fill="currentColor"/>
                </svg>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-8 mt-4 animate-fade-in">
            <div class="able-stat-card">
                <div class="flex justify-between items-center mb-4">
                    <span class="p-2 bg-blue-50 text-[#4680ff] rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                            <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">+ 12.5%</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">$24,300</h3>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Total Revenue</p>
            </div>

            <div class="able-stat-card">
                <div class="flex justify-between items-center mb-4">
                    <span class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-[10px] font-black text-purple-500 uppercase tracking-widest">30.6%</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">1,240</h3>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Total Products</p>
            </div>

            <div class="able-stat-card">
                <div class="flex justify-between items-center mb-4">
                    <span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">New</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">839</h3>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Tasks Active</p>
            </div>

            <div class="able-stat-card">
                <div class="flex justify-between items-center mb-4">
                    <span class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-[10px] font-black text-orange-500 uppercase tracking-widest">v1.2</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">2,067</h3>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Downloads</p>
            </div>
        </div>
    </x-slot>

    <div class="px-8 pb-12">
        <div class="able-card">
            <div class="p-8 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-black text-gray-900">Product Inventory</h2>
                <div class="flex gap-2">
                    <button class="p-2 hover:bg-gray-50 rounded-lg border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <button class="p-2 hover:bg-gray-50 rounded-lg border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="table data-table w-full text-left">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Preview</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th width="150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Able Pro Styled Modal -->
    <div id="ajaxModel" class="fixed inset-0 z-[60] overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div id="modalBackdrop" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
                <form id="productForm" name="productForm" class="p-0" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" id="product_id">
                    
                    <div class="px-8 py-6 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-xl font-black text-gray-900" id="modelHeading"></h3>
                        <button type="button" class="closeModal p-1 hover:bg-white rounded-md transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="px-8 py-8 space-y-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Item Designation</label>
                            <input type="text" name="name" id="name" placeholder="E.g. Wireless Headphones" required class="able-input font-semibold">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Unit Price ($)</label>
                                <input type="number" name="price" id="price" placeholder="0.00" step="0.01" required class="able-input font-bold text-blue-600">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Product Asset</label>
                                <input type="file" name="image" id="image" class="able-input text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Extended Remarks</label>
                            <textarea name="description" id="description" rows="3" placeholder="Additional details..." class="able-input text-sm"></textarea>
                        </div>
                    </div>

                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-100 flex flex-row-reverse gap-3">
                        <button type="submit" id="saveBtn" class="able-btn-primary">Save Changes</button>
                        <button type="button" class="closeModal px-6 py-2.5 rounded-lg font-semibold text-gray-500 hover:bg-white border border-transparent hover:border-gray-100 transition-all">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
        .img-rounded {
            @apply rounded-lg shadow-sm w-12 h-12 object-cover;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script type="text/javascript">
        $(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('products.index') }}",
                order: [[2, 'asc']],
                dom: '<"flex justify-between items-center px-8 py-4 bg-gray-50/50 border-b border-gray-100"lf>rt<"flex justify-between items-center px-8 py-6"ip>',
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'image', name: 'image', orderable: false, searchable: false},
                    {data: 'name', name: 'name', render: function(data) {
                        return '<span class="font-bold text-gray-900">' + data + '</span>';
                    }},
                    {data: 'price', name: 'price', render: function(data) {
                        return '<span class="px-2 py-1 bg-blue-50 text-[#4680ff] rounded-md font-bold text-xs">$' + parseFloat(data).toFixed(2) + '</span>';
                    }},
                    {data: 'description', name: 'description', render: function(data) {
                        return '<span class="text-gray-500 line-clamp-1">' + (data || "—") + '</span>';
                    }},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });

            $('#createNewProduct').click(function () {
                $('#saveBtn').html("Add Product");
                $('#product_id').val('');
                $('#productForm').trigger("reset");
                $('#modelHeading').html("Register New Product");
                $('#ajaxModel').removeClass('hidden');
            });

            $('body').on('click', '.editProduct', function () {
                var product_id = $(this).data('id');
                $.get("{{ route('products.index') }}" +'/' + product_id +'/edit', function (data) {
                    $('#modelHeading').html("Update Product Details");
                    $('#saveBtn').html("Update Product");
                    $('#ajaxModel').removeClass('hidden');
                    $('#product_id').val(data.id);
                    $('#name').val(data.name);
                    $('#price').val(data.price);
                    $('#description').val(data.description);
                })
            });

            $('#productForm').submit(function (e) {
                e.preventDefault();
                $('#saveBtn').html("Processing...");
                
                var formData = new FormData(this);
                var product_id = $('#product_id').val();
                var url = "{{ route('products.store') }}";
                
                if(product_id) {
                    url = "{{ url('products') }}/" + product_id;
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    data: formData,
                    url: url,
                    type: "POST",
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        $('#productForm').trigger("reset");
                        $('#ajaxModel').addClass('hidden');
                        table.draw();
                        Swal.fire({
                            icon: 'success',
                            title: 'Operation Successful',
                            text: data.success,
                            background: '#fff',
                            confirmButtonColor: '#4680ff',
                            customClass: { popup: 'rounded-2xl' }
                        });
                        $('#saveBtn').html("Save Changes");
                    },
                    error: function (data) {
                        $('#saveBtn').html("Save Changes");
                        Swal.fire('Error', 'Check all required fields.', 'error');
                    }
                });
            });

            $('body').on('click', '.deleteProduct', function () {
                var product_id = $(this).data("id");
                Swal.fire({
                    title: 'Confirm Deletion',
                    text: "This product will be permanently removed.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff5252',
                    cancelButtonColor: '#adb5bd',
                    confirmButtonText: 'Yes, Delete',
                    customClass: { popup: 'rounded-2xl' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "DELETE",
                            url: "{{ route('products.store') }}"+'/'+product_id,
                            success: function (data) {
                                table.draw();
                                Swal.fire('Deleted!', data.success, 'success');
                            }
                        });
                    }
                });
            });

            $('.closeModal, #modalBackdrop').click(function() {
                $('#ajaxModel').addClass('hidden');
            });
        });
    </script>
    @endpush
</x-app-layout>
