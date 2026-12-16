<html>
<head>
    <style>
        @media print {
            table {
                border-collapse: collapse;
                width: 100%;
            }
    
            th, td {
                text-align: left;
                padding: 8px;
                font: normal 12px Arial, Helvetica, sans-serif; 
                border: solid 1px #2E64FE;
            }
    
            tr:nth-child(even){background-color: #f2f2f2}
    
            th {
                background-color: #2E64FE;
                color: white;
                font-weight: bold;
            }
         }
        
        table {
            border-collapse: collapse;
            width: 100%;
        }
    
        th, td {
            text-align: center;
            padding: 8px;
            font: normal 12px Arial, Helvetica, sans-serif; 
            border: solid 1px #2E64FE;
        }
        
        .titulo {
            text-align: center;
            
        }
    
        tr:nth-child(even){background-color: #f2f2f2}
    
        th {
            background-color: #2E64FE;
            color: white;
        }
            
        body {
            font: normal 10px Arial, Helvetica, sans-serif; 
        }
    </style>
</head>
<body>



    <div class="row">
        <div class="col-md-12">
            <h2 class="titulo">Becas Creadas del {{ $datos['fecha_f'] }} al {{ $datos['fecha_t'] }}</h2>
            <table class="table table-bordered table-striped dataTable">
                <thead>
                    <tr>
                    <th>Csc.</th>
                    <th>Id</th>
                    <th>Estatus</th>
                        <th>Plantel</th>
                        <th>Matricula</th>
                        <th>Id</th>
                        <th>Alumno</th>
                        <th>Solicitud</th>
                        <th>Porcentaje</th>
                        <th>lectivo</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Creado en</th>
                        <th>Alta</th>
                        <th>U. Modificacion en</th>
                        <th>U. Modificacion</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i=0;
                    @endphp
        
                    @foreach($registros as $r)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>{{$r['autorizacion_beca_id']}}</td>
                        <td>{{$r['estatus']}}</td>
                        <td>{{$r['plantel']}}</td>
                        <td>{{$r['matricula']}}</td>
                        <td>{{$r['cliente_id']}}</td>
                        <td>{{$r['ape_paterno']}} {{$r['ape_materno']}} {{$r['nombre']}} {{$r['nombre2']}}</td>
                        <td>{{ $r['solicitud'] }}</td>
                        <td>{{$r['porcentaje']}}</td>
                        <td>{{$r['lectivo']}}</td>
                        <td>{{$r['inicio']}}</td>
                        <td>{{$r['fin']}}</td>
                        <td>{{$r->created_at->format('Y-m-d')}}</td>
                        <td>{{$r['usu_alta']}}</td>
                        <td>{{$r->updated_at->format('Y-m-d')}}</td>
                        <td>{{$r['usu_mod']}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    </div>
<script type="text/php">
    if (isset($pdf)){
        $font = $fontMetrics->getFont("Arial", "bold");
        $pdf->page_text(700, 590, "Página {PAGE_NUM} de {PAGE_COUNT}", $font, 10, array(0, 0, 0));
    }
</script>
</body>
</html>