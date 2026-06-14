@extends('layouts.presensi')
@section('header')
<link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/themes/smoothness/jquery-ui.css">

<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
    <ion-icon name="chevron-back-outline"></ion-icon>
</a>
    </div>
    <div class="pageTitle">Pengajuan Izin / Sakit</div>
    <div class="right"></div>
</div>
@endsection
@section('content')
<div class="row" style="margin-top:70px">
    <div class="col">
        <form method="POST" action="/presensi/storeizin" id="frmizin">
          @csrf
        <div class="row">
            <div class="col">
                <div class="form-group">
    <input type="text" id="tgl_izin" name="tgl_izin" data-type="date" class="form-control datepicker" placeholder="Tanggal">
</div>
  </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="form-group">
              <select name="status" id="status" class="form-control">
                <option value="">Izin / Sakit</option>
                <option value="i">Izin</option>
                <option value="s">Sakit</option>
              </select>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="form-group">
              <textarea name="keterangan" id="keterangan" cols="30" rows="5" class="form-control" placeholder="keterangan"></textarea>
            </textarea>
            </div>
            <div class="form-group">
              <button class="btn btn-primary w-100">Kirim</button>
            </div>
          </div>
        </div>
    </form>
    </div>
</div>
@endsection
@push('myscript')
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script>
var headerHtml = $("#material-header-holder .ui-datepicker-material-header");

var changeMaterialHeader = function(header, date) {
  var year   = date.format('YYYY');
  var month  = date.format('MMM');
  var dayNum = date.format('D');
  var isoDay = date.isoWeekday();
  
	var weekday = new Array(7);
	weekday[1] = "Monday";
	weekday[2] = "Tuesday";
	weekday[3] = "Wednesday";
	weekday[4] = "Thursday";
	weekday[5] = "Friday";
	weekday[6] = "Saturday";
	weekday[7]=  "Sunday";

  $('.ui-datepicker-material-day', header).text(weekday[isoDay]);
  $('.ui-datepicker-material-year', header).text(year);
  $('.ui-datepicker-material-month', header).text(month);
  $('.ui-datepicker-material-day-num', header).text(dayNum);
};

$.datepicker._selectDateOverload = $.datepicker._selectDate;
$.datepicker._selectDate = function(id, dateStr) {
  var target = $(id);
  var inst = this._getInst(target[0]);
  inst.inline = true;
  $.datepicker._selectDateOverload(id, dateStr);
  inst.inline = false;
  this._updateDatepicker(inst);
  
  headerHtml.remove();
  $(".ui-datepicker").prepend(headerHtml);
};

$(document).ready(function(){

    $("input[data-type='date']").datepicker({
        showButtonPanel: true,
        closeText: 'OK',
        onSelect: function(dateText) {
            changeMaterialHeader(headerHtml, moment(dateText, 'MM/DD/YYYY'));
        }
    });

    $("#tgl_izin").change(function(){
        alert("change jalan");

        var tgl_izin = $(this).val();

        $.ajax({
            type:'POST',
            url:'/presensi/cekpengajuanizin',
            data:{
                _token:"{{ csrf_token() }}",
                tgl_izin:tgl_izin
            },
            success:function(respond){
                alert(respond);
            },
            error:function(xhr){
                console.log(xhr.responseText);
            }
        });
    });

});
// VALIDASI FORM
$("#frmizin").submit(function () {

    var tgl_izin = $('#tgl_izin').val();
    var status = $('#status').val();
    var keterangan = $('#keterangan').val();

    if (tgl_izin == "") {
        Swal.fire({
  title: 'Oops!!!',
  text: 'Tanggal Harus Diisi',
  icon: 'warning',
  showConfirmButton: false
})
        return false;
    } 
    else if (status == "") {
        Swal.fire({
  title: 'Oops!!!',
  text: 'Status Harus Diisi',
  icon: 'warning',
  showConfirmButton: false
})
        return false;
    } 
    else if (keterangan == "") {
        Swal.fire({
  title: 'Oops!!!',
  text: 'Keterangan Harus Diisi',
  icon: 'warning',
  showConfirmButton: false
})
        return false;
    }
    return true;

});

changeMaterialHeader(headerHtml, moment());

$('#tgl_izin').datepicker('show');
</script>
@endpush