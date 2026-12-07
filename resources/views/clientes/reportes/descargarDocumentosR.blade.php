<html>
    <head>
        <style>
            @media print {
                table {
                    font-family: arial, sans-serif;
                    border-collapse: collapse;
                    width: 100%;
                    font-size: 10px;
                }

                td, th {
                    border: 1px solid #dddddd;
                    text-align: center;
                    padding: 10px;
                }

                tr:nth-child(even) { background: #dae5f4; }
                tr:nth-child(odd) { background: #fff; }
            }
/* 
            table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                width: 100%;
                font-size: 8px;
            }

            td th {
                border: 1px solid #dddddd;
                text-align: left;
                padding: 8px;
            }
            
            .altura {
                height: 100px;
            }
            
            .girar_texto {
                
                text-align: center;
                padding: 8px;
                transform: rotate(270deg);
                height: auto;
                
            }
            
            .centrar_texto {
                text-align: center;
                padding: 8px;
            }
            tr:nth-child(even) {
                background-color: #dddddd;
            }*/
        .SaltoDePagina
         {
          page-break-after: always;
          width:1200px;
          padding:10px;

         }
         
        .verticalText {
            writing-mode: vertical-lr;
            transform: rotate(90deg);
        } 
         
         body{
             font-family: arial, sans-serif;
         }
        h1, h3, h5, th { text-align: center; }
       
        th { font-size: 10px; max-width: 400px; padding: 2px 5px; border: 1px solid #dddddd;}
        td { font-size: 10px; padding: 2px 10px; color: #000; border: 1px solid #dddddd;}
        tr { background: #b8d1f3; border: 1px solid #dddddd;}
        tr:nth-child(even) { background: #dae5f4; }
        tr:nth-child(odd) { background: #fff; }
      
        </style>

    </head>
    <body>
        
        <div id="printeArea" class='SaltoDePagina'>
                <h3>Lista de Documentos Para Descargar</h3>
                {!! Form::open(array('route' => 'clientes.descargaMasivaDocs')) !!}
                @foreach($datos['documentos_f'] as $documento)
                    {{ Form::checkbox('documentos[]', $documento, true ) }}
                @endforeach
            <table>
                <tr>
                    <th>No.</th><th>Plantel</th>
                    <th><strong>Id Cliente</strong><label>*<input type="checkbox" id="seleccionar_todo">Seleccionar Todo</label></th>
                    <th>Matricula</th><th>S. cliente</th>
                    <th>S. Seguimiento</th>
                    <th>
                        <strong>Documentos</strong>
                    </th>
                </tr>
                @php
                    $i=1;
                @endphp
                
                @foreach($documentos_recibidos as $documento_recibido)
                    <tr>
                    <td>{{$i++}}</td><td>{{$documento_recibido['plantel']}}</td>
                    <td>
                        {{ Form::checkbox('clientes[]', $documento_recibido['cliente'], false, array('class'=>'marcarRecibido')) }}
                        <a href="{{ route('clientes.edit',$documento_recibido['cliente']) }}" target="_blank"> {{$documento_recibido['cliente']}} </a>
                        {{ $documento_recibido['nombre'] }} 
                    </td>
                    <td>{{$documento_recibido['matricula']}}</td>
                    <td>{{$documento_recibido['estatus_cliente']}}</td><td>{{$documento_recibido['estatus_seguimiento']}}</td>
                    <td>
                        @if($documento_recibido['total_documentos']<>0)
                        <table>
                            <thead>
                                <th>Documento</th><th>Tiene Archivo?</th><th>Extension</th>
                            </thead>
                            <tbody>
                                @foreach($documento_recibido['documentos'] as $doc_detalle)
                                <tr>            
                                    <td>{{ $doc_detalle['documento'] }}</td>
                                    <td>
                                        @if(!is_null($doc_detalle['archivo']))
                                        SI
                                        @else
                                        NO
                                        @endif
                                    </td>
                                    @if(!is_null($doc_detalle['archivo']))
                                    @php
                                    $array = explode('.', $doc_detalle['archivo']);
                                    @endphp
                                        <td @if(end($array)=="pdf") bgcolor="red" @endif>
                                            {{ end($array) }}
                                        </td>
                                        @else
                                        <td></td>
                                        @endif
                                    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </td>
                    </tr>
                @endforeach

                
            </table>
            <div class="well well-sm">
                <button type="submit" class="btn btn-primary">Procesar</button>
            </div>
            {!! Form::close() !!}
            
            
        </div>
        <!-- jQuery 2.1.4 -->
        <script src="{{ asset ('/bower_components/AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js') }}"></script>
        <script type="text/javascript">
            $('#seleccionar_todo').change(function(){
            if( $(this).is(':checked') ) {
                
            	$(".marcarRecibido").click();
            }else{
                
            	$(".marcarRecibido").removeAttr("checked","false");
            }
        });
        </script>

    </body>
</html>

