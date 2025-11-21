
@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
    <button type="button" class="btn btn-primary float-end add-category" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
       <i class="fa fa-plus me-2"></i> Tambah Kategori
    </button>
    <div class="clearfix"></div>

    <div class="row mt-2">
        <div class="col-sm-12">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Kategori</h4>


                </div>
                <div class="card-body">

                    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addCategoryModalLabel">Tambah Data Kategori</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <form action="{{ route('categories.store') }}" method="POST" id="insertKategori">
                                    @csrf

                                    <input type="hidden" value="" id="#edit_category_id">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Kategori</label>
                                            <input type="text" class="form-control" required id="edit_name" name="name"
                                                placeholder="Nama Kategori">
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="text-end m-3">
                                        <button type="button" class="btn   btn-light"
                                            data-bs-dismiss="modal">Close</button>
                                          <button type="submit" class="btn btn-success">Simpan</button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif


                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive mt-3">
                        <table class="table  datanew">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($categorys as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{url('subkategori', $category->id)}}"> {{ $category->name }}</a></td>
                                        <td>{{ $category->description }}</td>
                                        <td>
                                            <button type="button" value="{{ $category->id}}" class="btn btn-sm text-success edit-category" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                               <i class="fa fa-edit"></i>

                                            </button>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn text-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>


                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            $('.add-category').on('click', function() {

                $("#addCategoryModalLabel").html("Tambah Kategori");
                $('#edit_name').val("");
                $('#edit_description').val("");
                $('#edit_category_id').val("");

            });



            $('.edit-category').on('click', function() {
                var categoryId = $(this).val();
                $("#addCategoryModalLabel").html("Edit Kategori");

                var newAction = '/kategori/update/' + categoryId;
                    $('#insertKategori').attr('action', newAction);
                $.ajax({
                    url: '{{ url("kategori/ajax_edit") }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: "id=" + categoryId,
                    dataType: 'json',
                    success: function(data_return) {
                        $('#edit_name').val(data_return.name);
                        $('#edit_description').val(data_return.description);
                        $('#edit_category_id').val(data_return.id);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        alert('Gagal mengambil data kategori.');
                    }
                });
            });


            setTimeout(function() {
                $('.alert-success').fadeOut('slow');
            }, 3000); // Menutup alert setelah 3 detik (3000 ms)

            setTimeout(function() {
                $('.alert-danger').fadeOut('slow');
            }, 3000); // Menutup alert setelah 3 detik (3000 ms)


        });
    </script>
@endpush
