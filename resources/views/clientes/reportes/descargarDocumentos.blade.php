@extends('plantillas.admin_template')

@include('seguimientos._common')

@section('header')
    <ol class="breadcrumb">
        <li><a href="{{ route('home') }}"><span class="glyphicon glyphicon-home" aria-hidden="true"></span></a></li>
        <li><a href="{{ route('seguimientos.index') }}">@yield('seguimientosAppTitle')</a></li>
        <li class="active">Descargar Documentos</li>
    </ol>

    <div class="page-header">
        <h3><i class="glyphicon glyphicon-plus"></i> @yield('seguimientosAppTitle') / Descargar Documentos </h3>
    </div>
@endsection

@section('content')
    @include('error')

    <div class="row">
        <div class="col-md-12">

            {!! Form::open(['route' => 'clientes.descargarDocumentosR', 'id' => 'frm_analitica']) !!}

            <div class="form-group col-md-6 @if ($errors->has('plantel_f')) has-error @endif">
                <label for="plantel_f-field">Plantel de:</label>
                {!! Form::select('plantel_f', $planteles, null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'plantel_f-field',
                ]) !!}
                @if ($errors->has('plantel_f'))
                    <span class="help-block">{{ $errors->first('plantel_f') }}</span>
                @endif
            </div>

            <div class="form-group col-md-4 @if ($errors->has('especialidad')) has-error @endif">
                <label for="especialidad-field">Especialidad</label>
                {!! Form::select('especialidad_id', [], null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'especialidad_id-field',
                ]) !!}
                <div id='loading10' style='display: none'><img src="{{ asset('images/ajax-loader.gif') }}"
                        title="Enviando" /></div>
                @if ($errors->has('especialidad'))
                    <span class="help-block">{{ $errors->first('especialidad') }}</span>
                @endif
            </div>
            <div class="form-group col-md-4 @if ($errors->has('nivel_id')) has-error @endif">
                <label for="nivel_id-field">Nivel</label>
                {!! Form::select('nivel_id', [], null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'nivel_id-field',
                ]) !!}
                <div id='loading11' style='display: none'><img src="{{ asset('images/ajax-loader.gif') }}"
                        title="Enviando" /></div>
                @if ($errors->has('nivel_id'))
                    <span class="help-block">{{ $errors->first('nivel_id') }}</span>
                @endif
            </div>
            <div class="form-group col-md-4 @if ($errors->has('grado_id')) has-error @endif">
                <label for="grado_id-field">Grado</label>
                {!! Form::select('grado_id', $list['Grado'], isset($input['grado_id']) ? $input['grado_id'] : null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'grado_id-field',
                ]) !!}
                <div id='loading12' style='display: none'><img src="{{ asset('images/ajax-loader.gif') }}"
                        title="Enviando" /></div>
                @if ($errors->has('grado_id'))
                    <span class="help-block">{{ $errors->first('grado_id') }}</span>
                @endif
            </div>
            <div class="form-group col-md-4 @if ($errors->has('lectivo_id')) has-error @endif">
                <label for="lectivo_id-field">Periodo Lectivo</label>
                {!! Form::select('lectivo_id', $list['Lectivo'], isset($input['lectivo_id']) ? $input['lectivo_id'] : null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'lectivo_id-field',
                ]) !!}
                @if ($errors->has('lectivo_id'))
                    <span class="help-block">{{ $errors->first('lectivo_id') }}</span>
                @endif
            </div>
            <div class="form-group col-md-4 @if ($errors->has('grupo_id')) has-error @endif">
                <label for="grupo_id-field" id="lbl_disponibles">De Grupo </label>
                {!! Form::select('grupo_id', [], isset($input['grupo_id']) ? $input['grupo_id'] : null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'grupo_id-field',
                ]) !!}
                @if ($errors->has('grupo_id'))
                    <span class="help-block">{{ $errors->first('grupo_id') }}</span>
                @endif
            </div>

            <div class="form-group col-md-6 @if ($errors->has('documentos_f')) has-error @endif">
                <label for="documentos_f-field">Documentos:</label>
                {!! Form::select('documentos_f[]', $cmbDocs, null, [
                    'class' => 'form-control select_seguridad',
                    'id' => 'documentos_f-field',
                    'multiple' => true,
                ]) !!}
                @if ($errors->has('documentos_f'))
                    <span class="help-block">{{ $errors->first('documentos_f') }}</span>
                @endif
            </div>
            <div class="row">
            </div>
            <div class="well well-sm">
                <button type="submit" class="btn btn-primary">Ver</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {

            getCmbEspecialidad();

            getCmbNivel();

            getCmbGrado();

            getCmbGrupo();

            getCmbPeriodoEstudios($('#grupo_to-field option:selected').val(), $(
                '#periodo_estudios_to-field option:selected').val());
            peri = $('#periodo_estudios_to-field option:selected').val();

            $('#plantel_f-field').change(function() {
                getCmbGrupo();

            });



            $('#plantel_f-field').change(function() {
                getCmbEspecialidad();

            });



            $('#especialidad_id-field').change(function() {
                getCmbNivel();
            });



            $('#nivel_id-field').change(function() {
                getCmbGrado();
            });

            $('#grado_id-field').change(function() {
                getCmbGrupo();
            });
        });

        function getCmbEspecialidad() {
            //var $example = $("#especialidad_id-field").select2();
            var a = $('#frm_academica').serialize();
            $.ajax({
                url: '{{ route('especialidads.getCmbEspecialidad') }}',
                type: 'GET',
                data: "plantel_id=" + $('#plantel_f-field option:selected').val() + "&especialidad_id=" +
                    $('#especialidad_id-field option:selected').val() + "",
                dataType: 'json',
                beforeSend: function() {
                    $("#loading10").show();
                },
                complete: function() {
                    $("#loading10").hide();
                },
                success: function(data) {
                    //$example.select2("destroy");
                    $('#especialidad_id-field').html('');

                    //$('#especialidad_id-field').empty();
                    $('#especialidad_id-field').append($('<option></option>').text('Seleccionar')
                        .val('0'));

                    $.each(data, function(i) {
                        //alert(data[i].name);
                        //if(data[i].bnd_activo==1){
                        $('#especialidad_id-field').append("<option " + data[i].selectec +
                            " value=\"" + data[i].id + "\">" + data[i].name +
                            "<\/option>");
                        //}
                        //$('#especialidad_id-field').append("<option "+data[i].selectec+" value=\""+data[i].id+"\">"+data[i].name+"<\/option>");
                    });
                    //$example.select2();
                }
            });
        }

        function getCmbNivel() {
            //var $example = $("#especialidad_id-field").select2();
            var a = $('#frm_academica').serialize();
            $.ajax({
                url: '{{ route('nivels.getCmbNivels') }}',
                type: 'GET',
                data: "plantel_id=" + $('#plantel_f-field option:selected').val() + "&especialidad_id=" +
                    $('#especialidad_id-field option:selected').val() + "&nivel_id=" + $(
                        '#nivel_id-field option:selected').val() + "",
                dataType: 'json',
                beforeSend: function() {
                    $("#loading11").show();
                },
                complete: function() {
                    $("#loading11").hide();
                },
                success: function(data) {
                    //alert(data);
                    //$example.select2("destroy");
                    $('#nivel_id-field').html('');
                    //$('#especialidad_id-field').empty();
                    $('#nivel_id-field').append($('<option></option>').text('Seleccionar').val(
                        '0'));

                    $.each(data, function(i) {
                        //alert(data[i].name);
                        //if(data[i].bnd_activo==1){
                        $('#nivel_id-field').append("<option " + data[i].selectec +
                            " value=\"" + data[i].id + "\">" + data[i].name +
                            "<\/option>");
                        //}
                        //$('#nivel_id-field').append("<option "+data[i].selectec+" value=\""+data[i].id+"\">"+data[i].name+"<\/option>");
                    });
                    //$example.select2();
                }
            });
        }

        function getCmbGrado() {
            //var $example = $("#especialidad_id-field").select2();
            var a = $('#frm_academica').serialize();
            $.ajax({
                url: '{{ route('grados.getCmbGrados') }}',
                type: 'GET',
                data: "plantel_id=" + $('#plantel_f-field option:selected').val() + "&especialidad_id=" +
                    $('#especialidad_id-field option:selected').val() + "&nivel_id=" + $(
                        '#nivel_id-field option:selected').val() + "&grado_id=" + $(
                        '#grado_id-field option:selected').val() + "",
                dataType: 'json',
                beforeSend: function() {
                    $("#loading12").show();
                },
                complete: function() {
                    $("#loading12").hide();
                },
                success: function(data) {
                    //alert(data);
                    //$example.select2("destroy");
                    $('#grado_id-field').html('');
                    //$('#especialidad_id-field').empty();
                    $('#grado_id-field').append($('<option></option>').text('Seleccionar').val(
                        '0'));

                    $.each(data, function(i) {
                        //alert(data[i].name);
                        //if(data[i].bnd_activo==1){
                        $('#grado_id-field').append("<option " + data[i].selectec +
                            " value=\"" + data[i].id + "\">" + data[i].name +
                            "<\/option>");
                        //}
                        //$('#grado_id-field').append("<option "+data[i].selectec+" value=\""+data[i].id+"\">"+data[i].name+"<\/option>");
                    });
                    //$example.select2();
                }
            });
        }

        function getCmbPeriodoEstudios(grupo, periodo) {
            //var $example = $("#especialidad_id-field").select2();

            $.ajax({
                url: '{{ route('grupos.cbmPeriodosEstudio') }}',
                type: 'GET',
                data: "grupo=" + grupo +
                    "&periodo=" + periodo,
                dataType: 'json',
                beforeSend: function() {
                    $("#loading13").show();
                },
                complete: function() {
                    $("#loading13").hide();
                },
                success: function(data) {
                    //$example.select2("destroy");
                    $('#periodo_estudios_to-field').empty('');

                    //$('#especialidad_id-field').empty();
                    $('#periodo_estudios_to-field').append($('<option></option>').text(
                        'Seleccionar').val('0'));
                    $.each(data, function(i) {
                        //alert(data[i].name);
                        //if(data[i].bnd_activo==1){
                        $('#periodo_estudios_to-field').append("<option " + data[i]
                            .selectec + " value=\"" + data[i].id + "\">" + data[i]
                            .name + "<\/option>");
                        //}


                    });
                    //$example.select2();
                }
            });
        }

        function getCmbGrupo() {
            //var $example = $("#especialidad_id-field").select2();
            var a = $('#frm_academica').serialize();
            $.ajax({
                url: '{{ route('grupos.getCmbGrupoXCombinacion') }}', //antes era grupos.getCmbGrupo
                type: 'GET',
                data: {
                    //"plantel_f=" + $('#plantel_f-field option:selected').val() + "&grupo_id=" + $('#grupo_to-field option:selected').val() + "",
                    'plantel_id': $('#plantel_f-field option:selected').val(),
                    'especialidad_id': $('#especialidad_id-field option:selected').val(),
                    'nivel_id': $('#nivel_id-field option:selected').val(),
                    'grado_id': $('#grado_id-field option:selected').val(),
                    'grupo_id': $('#grupo_id-field option:selected').val(),
                },
                dataType: 'json',
                beforeSend: function() {
                    $("#loading13").show();
                },
                complete: function() {
                    $("#loading13").hide();
                },
                success: function(data) {
                    //$example.select2("destroy");
                    $('#grupo_id-field').html('');

                    //$('#especialidad_id-field').empty();
                    $('#grupo_id-field').append($('<option></option>').text('Seleccionar').val(
                        '0'));

                    $.each(data, function(i) {
                        //alert(data[i].name);
                        //if(data[i].bnd_activo==1){
                        $('#grupo_id-field').append("<option " + data[i].selectec +
                            " value=\"" + data[i].id + "\">" + data[i].name +
                            "<\/option>");
                        //}

                    });
                    //$example.select2();
                }
            });
        }
    </script>
@endpush
