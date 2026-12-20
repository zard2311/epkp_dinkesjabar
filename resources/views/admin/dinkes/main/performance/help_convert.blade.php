<!-- Modal 1 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
<div class="modal fade" id="modal-convert" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,.05);">
                <h5 class="modal-title" id="exampleModalLabel">
                    Apa itu Skor Hasil Konversi?
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <p class="text-justify">Merupakan <b>skor yang diperoleh puskesmas dari suatu indikator,
                                yang dihitung dengan membandingkan perolehan nilai sesuai kondisi dilapangan dengan
                                target capaian.</b></p>
                        <p class="text-justify">Masing-masing indikator memiliki batas perolehan skor yaitu 0-100,
                            apabila nilai sesuai kondisi dilapangan melampaui batasan tersebut, maka <u>puskesmas akan
                                mendapatkan nilai min/max dari batasan tersebut</u></p>
                        <p class="text-justify">Skor inilah yang dirata-rata untuk <u>memperoleh skor akhir</u></p>
                        <p>
                        <div class="row text-center">
                            <div class="col-12 font-weight-bold mb-2">
                                Cara Perhitungan
                            </div>
                            <div class="col-12">
                                <img src="{{asset('assets/img/convert.png')}}" class="img-fluid" alt="">
                            </div>
                        </div>
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
