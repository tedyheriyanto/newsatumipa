@if (Route::currentRouteName() === 'dosen.grade.create.semhas')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Nilai Semhas
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            </x-slot>
            <style>
                .ck-editor__editable {
                    min-height: 150px;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = [ 'Nilai Seminar Hasil']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    @foreach($sempro as $smp)
                    @endforeach
                    <x-widgets.card-primary title=" {{Str::limit(Str::title($smp->mahasiswa->nama_lengkap), 15);}}">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark kembali">
                                    << Kembali </a>
                            </div>
                        </x-slot:before>
                        <form action="{{ route('dosen.grade.store.semhas',$smp->id) }}" method="POST">
                            <div>
                                <table class="table  style-1 dt-table-hover ">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;" width="60%"><b>Indikator Penilaian</b></th>
                                            <th style="text-align:center;" width="10%"><b>Bobot</b></th>
                                            <th style="text-align:center;" width="15%"><b>Nilai</b></th>
                                            <th style="text-align:center;" width="15%"><b>Terbobot</b></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @csrf
                                        @foreach($parameter as $param)
                                        <tr>
                                            <td>
                                                <div style="white-space:normal; width:100%">
                                                    <p>{!!$param->indikator!!}</p>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" style="font-size: 15px;" class="form-control-plaintext  text-center" id="persen{{$loop->index}}" value="{{$param->persentase}}%" disabled>
                                            </td>
                                            <td>
                                                <input type="number" min="0" max="100" class="form-control text-center" name="nilai[]" id="nilai{{$loop->index}}" required>
                                            </td>
                                            <td>
                                                <input class="form-control  text-center  bg-transparent text-dark border-0" name="hasil[]" id="hasil{{$loop->index}}" required readonly>
                                            </td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td style="text-align:center;"><label for="staticEmail" class="col col-form-label text-center fs-6"><b>Total</b></label></td>
                                            <td style="text-align:center;"><input type="text" readonly class="form-control fs-6 text-center bg-transparent text-dark border-0 " name="result" id="total"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi</b></label>
                                <textarea class="form-control" placeholder="Masukkan evaluasi" name="deskripsi" id="deskripsi"></textarea>
                            </div>

                            <div class="float-end mt-4">
                                <button type="submit" id="submit-button" class="btn btn-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                        <polyline points="17 21 17 13 7 13 7 21" />
                                        <polyline points="7 3 7 8 15 8" />
                                    </svg>
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#submit-button").click(function() {
                            var form = $(this).closest('form');
                            var isValid = true;

                            // Check if any input fields are empty
                            form.find(':input').each(function() {
                                // Check if any input fields are empty

                                if ($(this).prop('required') && $(this).val() === '' || $(this).prop('max') && $(this).val() > 100) {
                                    isValid = false;
                                    return false;
                                }
                            });
                            // If the form data is valid, submit the form
                            if (isValid) {
                                var btn = $(this);
                                btn.html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu...</span>');
                                btn.prop('disabled', true);
                                form.submit();
                            }
                        });
                    });


                    $(document).ready(function() {
                        ClassicEditor
                            .create(document.querySelector('#deskripsi'))
                            .then(newEditor => {
                                editor = newEditor;
                            })
                            .catch(error => {
                                console.error(error);
                            });

                        $(".kembali").click(function() {
                            var deskripsiValue = editor.getData();
                            var values = [];
                            $("input[name='nilai[]']").each(function() {
                                var value = $(this).val();
                                // Add the value to the array
                                values.push(value);
                            });
                            if (deskripsiValue !== "" || values != ",") {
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
                                        window.location.href = "{{ route('dosen.index.semhas') }}";
                                    }
                                });
                            } else {
                                window.location.href = "{{ route('dosen.index.semhas') }}";
                            }

                        });
                    });

                    $(document).ready(function() {
                        var hasilArray = [];

                        $.each($('input[name="nilai[]"]'), function(index, element) {
                            $(element).on('input', function() {
                                let nilai = parseFloat($(element).val()) || 0;
                                let persen = parseFloat($('#persen' + index).val()) || 0;
                                let hasil = parseFloat(((nilai * persen) / 100).toFixed(2))
                                $('#hasil' + index).val(hasil);
                                hasilArray[index] = hasil;

                                // Update the total value
                                var total = calculateTotal();
                                $('#total').val(total);
                            });
                        });

                        function calculateTotal() {
                            var total = 0;
                            for (var i = 0; i < hasilArray.length; i++) {
                                total += hasilArray[i];
                            }
                            return parseFloat(total.toFixed(2)); // Rounds the total to 2 decimal places
                        }


                    });
                </script>
                </x-slot>
</x-base-layout>
@elseif (Route::currentRouteName() === 'dosen.show.grade.riwayat.semhas')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Nilai Semhas
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = [ 'Nilai Seminar Hasil']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    @foreach($sempro as $smp)
                    @endforeach
                    <x-widgets.card-primary title="Nilai {{Str::limit(Str::title($smp->mahasiswa->nama_lengkap), 15)}}">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('dosen.index.riwayat.semhas') }}">
                                    << Kembali </a>
                            </div>
                        </x-slot:before>
                        <div>
                            <table class="table table-borderless align-middle ">
                                <thead class="table-light">
                                    <tr>
                                        <th style="text-align:center;" width="60%"><b>Indikator Penilaian</b></th>
                                        <th style="text-align:center;" width="15%"><b>Bobot</b></th>
                                        <th style="text-align:center;" width="12%"><b>Nilai</b></th>
                                        <th style="text-align:center;" width="13%"><b>Nilai Terbobot</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @csrf
                                    @foreach($penilaian as $key => $param)
                                    <tr>
                                        <td>
                                            <div style="white-space:normal; width:100%">
                                                <p>{!!$param->parameterPenilaian->indikator!!}</p>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control  text-center  bg-transparent text-dark border-0" id="persen{{$loop->index}}" value="{{$parameter[$key]}}%" readonly>
                                        </td>
                                        <td>
                                            <input class="form-control  text-center  bg-transparent text-dark border-0" name="nilai[]" id="nilai{{$loop->index}}" value="{{$nilai[$key]}}" readonly>
                                        </td>
                                        <td>
                                            <input class="form-control  text-center  bg-transparent text-dark border-0" name="nilai[]" id="nilai{{$loop->index}}" value="{{$terbobot[$key]}}" readonly required>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td style="text-align:center;">
                                            <label for="staticEmail" class="col col-form-label text-center fs-6">Total</label>
                                        </td>
                                        <td style="text-align:center;">
                                            @if ($pembimbing_1 === true)
                                            <input style="width: 100px;" type="text" readonly class="form-control fs-6 text-center bg-transparent text-dark border-0 " name="result" id="total" value="{{$smp->total_nilai_pembimbing_1}}">
                                            @elseif ($pembimbing_2 === true)
                                            <input style="width: 100px;" type="text" readonly class="form-control fs-6 text-center bg-transparent text-dark border-0 " name="result" id="total" value="{{$smp->total_nilai_pembimbing_2}}">
                                            @elseif ($penguji_1 === true)
                                            <input style="width: 100px;" type="text" readonly class="form-control fs-6 text-center bg-transparent text-dark border-0 " name="result" id="total" value="{{$smp->total_nilai_penguji_2}}">
                                            @elseif ($penguji_2 === true)
                                            <input style="width: 100px;" type="text" readonly class="form-control fs-6 text-center bg-transparent text-dark border-0 " name="result" id="total" value="{{$smp->total_nilai_penguji_2}}">
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                        <div>
                            @if ($pembimbing_1 === true)
                            @if($smp->catatan_ta_pembimbing_1 !=null)
                            <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi:</b></label>
                            <p>{!!$smp->catatan_ta_pembimbing_1!!}</p>
                            @endif
                            @elseif ($pembimbing_2 === true)
                            @if($smp->catatan_ta_pembimbing_2 !=null)
                            <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi:</b></label>
                            <p>{!!$smp->catatan_ta_pembimbing_2!!}</p>
                            @endif
                            @elseif ($penguji_1 === true)
                            @if($smp->catatan_ta_penguji_1 !=null)
                            <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi:</b></label>
                            <p>{!!$smp->catatan_ta_penguji_1!!}</p>
                            @endif
                            @elseif ($penguji_2 === true)
                            @if($smp->catatan_ta_penguji_2 !=null)
                            <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi:</b></label>
                            <p>{!!$smp->catatan_ta_penguji_2!!}</p>
                            @endif
                            @endif
                            <div class="float-end mt-4">
                                <a class="btn btn-warning" href="{{ route('dosen.edit.grade.riwayat.semhas',$smp->id) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                    </svg>
                                    Ubah
                                </a>
                            </div>
                        </div>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                </script>
                </x-slot>
</x-base-layout>
@endif