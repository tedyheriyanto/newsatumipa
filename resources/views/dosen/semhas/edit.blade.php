<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Detail Semhas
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

            <x-widgets.breadcumb :titles="$titles = [ 'Nilai Seminar Proposal']" />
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
                    <x-widgets.card-primary title="Edit Nilai  {{Str::limit(Str::title($smp->mahasiswa->nama_lengkap), 15);}}">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark kembali">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        <form action="{{ route('dosen.update.grade.riwayat.semhas',$smp->id) }}" method="POST">
                            <div class="table-responsive">
                                <table class="table table-borderless">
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
                                        @foreach($ubah as $key => $ubh)
                                        <tr>
                                            <td>
                                                <div style="white-space:normal; width:100%">{!!$ubh->indikator!!}</div>
                                            </td>
                                            <td>
                                                @if (count($ubah) > count($parameter))
                                                <?php $parameter[] = null; ?>
                                                @endif
                                                <input type="text" class="form-control  text-center  bg-transparent text-dark border-0 " id="persen{{$loop->index}}" value="{{$parameter[$key]}}%" disabled>
                                            </td>
                                            <td>
                                                @if (count($ubah) > count($nilai))
                                                <?php $nilai[] = null; ?>
                                                @endif
                                                <input type="number" min="0" max="100" class="form-control  text-center nilai" name="nilai[]" id="nilai{{$loop->index}}" value="{{$nilai[$key]}}" required>
                                            </td>
                                            <td>
                                                @if (count($ubah) > count($terbobot))
                                                <?php $terbobot[] = null; ?>
                                                @endif
                                                <input class="form-control  text-center  bg-transparent text-dark border-0" name="hasil[]" id="hasil{{$loop->index}}" value="{{$terbobot[$key]}}" readonly required>
                                            </td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td style="text-align:center;">
                                                <label for="staticEmail" class="col col-form-label text-center fs-6"><b>Total</b></label>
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
                                <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi</b></label>
                                <textarea class="form-control" name="deskripsi" id="deskripsi">{{$smp->catatan_ta_pembimbing_1}}</textarea>
                                @elseif ($pembimbing_2 === true)
                                <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi</b></label>
                                <textarea class="form-control" name="deskripsi" id="deskripsi">{{$smp->catatan_ta_pembimbing_2}}</textarea>
                                @elseif ($penguji_1 === true)
                                <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi</b></label>
                                <textarea class="form-control" name="deskripsi" id="deskripsi">{{$smp->catatan_ta_penguji_1}}</textarea>
                                @elseif ($penguji_2 === true)
                                <label for="deskripsi" class="col-form-label"><b>Catatan Evaluasi</b></label>
                                <textarea class="form-control" name="deskripsi" id="deskripsi">{{$smp->catatan_ta_penguji_2}}</textarea>
                                @endif
                                <div class="float-end mt-4">
                                    <button type="submit" id="submit-button" class="btn btn-warning">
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
                <script type="text/javascript">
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
                            var nilai = [];
                            var dbNilai = jQuery.parseJSON('{{$nilai}}');
                            var pembimbing_1 = "<?php echo $pembimbing_1; ?>";
                            var dbPembimbing1 = "{!!$smp->catatan_ta_pembimbing_1!!}"
                            var pembimbing_2 = "<?php echo $pembimbing_2; ?>";
                            var dbPembimbing2 = "{!!$smp->catatan_ta_pembimbing_2!!}"
                            var penguji_1 = "<?php echo $pembimbing_2; ?>";
                            var dbPenguji1 = "{!!$smp->catatan_ta_penguji_1!!}"
                            var penguji_2 = "<?php echo $pembimbing_2; ?>";
                            var dbPenguji2 = "{!!$smp->catatan_ta_penguji_2!!}"

                            function arrayEquals(nilai, dbNilai) {
                                return JSON.stringify(nilai) === JSON.stringify(dbNilai);
                            }

                            $("input[name='nilai[]']").each(function() {
                                var value = $(this).val();
                                var intValue = parseInt(value);
                                // Add the value to the array
                                if (!isNaN(intValue)) {
                                    nilai.push(intValue);
                                }
                            });

                            if (pembimbing_1 === "1") {
                                if (deskripsiValue !== dbPembimbing1 || !arrayEquals(nilai, dbNilai)) {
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
                                            window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                        }
                                    });
                                } else {
                                    window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                }
                            } else if (pembimbing_2 === "1") {
                                if (deskripsiValue !== dbPembimbing2 || !arrayEquals(nilai, dbNilai)) {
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
                                            window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                        }
                                    });
                                } else {
                                    window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                }
                            } else if (penguji_1 === "1") {
                                if (deskripsiValue !== dbPenguji1 || !arrayEquals(nilai, dbNilai)) {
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
                                            window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                        }
                                    });
                                } else {
                                    window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                }
                            } else if (penguji_2 === "1") {
                                if (deskripsiValue !== dbPenguji2 || !arrayEquals(nilai, dbNilai)) {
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
                                            window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                        }
                                    });
                                } else {
                                    window.location.href = "{{ route('dosen.show.grade.riwayat.semhas',$smp->id) }}";
                                }
                            }

                        });
                    });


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
                        let hasilArray = [];

                        $('input[name="nilai[]"]').on('input', function() {
                            let nilai = parseFloat($(this).val()) || 0;
                            let persen = parseFloat($('#persen' + this.index).val()) || 0;
                            let hasil = parseFloat(((nilai * persen) / 100).toFixed(2));
                            $('#hasil' + this.index).val(hasil);
                            hasilArray[this.index] = hasil;

                            let total = hasilArray.reduce((a, b) => a + b, 0);
                            $('#total').val(total.toFixed(2));
                        });

                        let inputs = document.getElementsByName('nilai[]');
                        let totalEl = document.getElementById('total');
                        for (let i = 0; i < inputs.length; i++) {
                            inputs[i].index = i;
                            inputs[i].addEventListener('input', function() {
                                let result = 0;
                                for (let j = 0; j < inputs.length; j++) {
                                    let persen = document.getElementById('persen' + j).value;
                                    let nilai = document.getElementById('nilai' + j).value;
                                    result += parseFloat(nilai) * (parseFloat(persen) / 100);
                                }
                                totalEl.value = result.toFixed(2);
                            });
                        }
                    });


                    // var result = 0;
                    // var inputs = document.getElementsByName('nilai[]');
                    // var total = document.getElementById('total');
                    // for (var i = 0; i < inputs.length; i++) {
                    //     inputs[i].addEventListener('input', function() {
                    //         result = 0;
                    //         for (var i = 0; i < inputs.length; i++) {
                    //             var persen = document.getElementById('persen' + i).value;
                    //             var nilai = document.getElementById('nilai' + i).value;
                    //             result += parseInt(nilai) * (parseInt(persen) / 100);
                    //         }
                    //         total.value = result.toFixed(2);
                    //     });
                    // }
                </script>

                </x-slot>
</x-base-layout>