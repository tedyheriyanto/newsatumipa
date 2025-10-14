<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Bidang Minat
        </x-slot>
        <x-slot:headerFiles>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = [ route('minat.index') =>'Bidang Minat']" />
            <div class="row layout-top-spacing">
                @if ($errors->any())
                <x-widgets.alert type="danger">
                    <x-slot:message>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Tambah Bidang Minat">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark kembali"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <form action="{{ route('minat.store') }}" method="POST">
                            @csrf
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="minat">Bidang Minat</label>
                                        <input type="text" class="form-control" id="minat" name="minat" required>
                                    </div>
                                </div>
                            </div>
                            <div class="float-end">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <button id="submit-button" type="submit" class="btn btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </div>

                        </form>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
                    $(document).ready(function() {
                        $("#submit-button").click(function() {
                            var form = $(this).closest('form');
                            var isValid = true;

                            // Check if any input fields are empty
                            form.find(':input').each(function() {
                                if ($(this).prop('required') && $(this).val() === '') {
                                    isValid = false;
                                    return false; // Break out of the each loop
                                }
                            });

                            // If the form data is valid, submit the form
                            if (isValid) {
                                var btn = $(this);
                                btn.html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu...</span>');
                                btn.prop('disabled', true);
                                form.submit();
                            } else {
                                // Show an error message to the user, e.g., "Please fill out all required fields"
                            }
                        });
                    });

                    $(document).on('click', '.kembali', function() {
                        var minat = $("#minat").val();
                        if (minat !== "") {
                            Swal.fire({
                                title: 'Apakah anda yakin?',
                                text: "Segala perubahan tidak akan disimpan",
                                icon: "warning",
                                confirmButtonText: "Ya",
                                cancelButtonText: "Tidak",
                                showCancelButton: true,
                                confirmButtonColor: "#28A745",
                                cancelButtonColor: "#d33",
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('minat.index') }}";
                                }
                            });
                        } else {
                            window.location.href = "{{ route('minat.index') }}";
                        }

                    });
                </script>
            </x-slot:footerFiles>
</x-base-layout>