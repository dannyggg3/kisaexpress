@php
    use \Milon\Barcode\DNS1D;
    $d = new DNS1D();
    $user_role = auth()->user()->role;
    $admin  = 1;
    $code = filter_var($shipment->code, FILTER_SANITIZE_NUMBER_INT);

    //country form
    $country = Modules\Cargo\Entities\Country::where('id', $shipment->from_country_id)->first();
    $state= Modules\Cargo\Entities\State::where('id', $shipment->from_state_id)->first();
    //agencia de envio
    $agency = Modules\Cargo\Entities\Branch::where('id', $shipment->branch_id)->first();

    //dd($agency);

    //country to
    $country_to = Modules\Cargo\Entities\Country::where('id', $shipment->to_country_id)->first();
    $state_to= Modules\Cargo\Entities\State::where('id', $shipment->to_state_id)->first();
    $area= Modules\Cargo\Entities\Area::where('id', $shipment->to_area_id)->first();

    //get json {"es":"Newark (MACARA EXPRESS)","ar":null,"bn":null,"en":null,"ger":null,"tr":null,"zh":null}
    $area_name = json_decode($area->name, true);
    $area->name=  $area_name['es'];

   // dd($country, $state, $agency, $country_to, $state_to, $area);

   //cliente
    $client = Modules\Cargo\Entities\Client::where('id', $shipment->client_id)->first();
    $client_address = Modules\Cargo\Entities\ClientAddress::with('country','area','state')->where('client_id', $shipment->client_id)->first();


    //dd($shipment->reciver_name);
    //recive to uupoercase
    $reciver = Modules\Cargo\Entities\Receiver::where('name', $shipment->reciver_name)
    //->where('reciver_address', $shipment->reciver_address)
    ->first();
    // "id" => 1
    // "user_id" => 1
    // "name" => "JOSE QUINATOA"
    // "country_code" => "+593"
    // "reciver_address" => "192 DE WYCKOFF"
    // "receiver_mobile" => "99 056 2932"
    // "is_archived" => 0
    // "branch_id" => 1
    // "created_at" => "2024-01-22 11:30:23"
    // "updated_at" => "2024-02-07 22:52:27"
    // "document" => "9847564534"
    //

    //shipment package
    $shipment_package = Modules\Cargo\Entities\PackageShipment::where('shipment_id', $shipment->id)->first();


    $costos= json_decode($shipment->price_package,true);


   // {"cost_libra":"12.00","cargo_libra":"12.00","descuento_por":"0.00","subtotal":"12.00","iva":"1.44","iva_por":"12.00","cargo_guia":"5.00","impuestos":"0","otros":"0","fob_v":"0","cargo_seguro":"0.00","cargo_domicilio":"0","num_piezas":"0","total_final":"18.44"}




   $datos=$state_to->name.' - '.$area->address.' - '.$area->postal_code;


@endphp

@extends('cargo::adminLte.layouts.master')

@section('pageTitle')
    {{ __('cargo::view.package_list') }}
@endsection

@section('content')
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <!-- begin::Card-->
        <div class="overflow-hidden card card-custom">

                <!-- begin: Invoice-->
                <!-- begin: Invoice header-->


                <div id="page1-div" style="position:relative;width:892px;height:1262px;">
                    <img width="1000"  height="1262" src="{{ asset('images/3.jpeg')}}" alt="background image"/>
                    <p style="position:absolute;top:84px;left:340px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:84px;left:467px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:64px;left:513px;white-space:nowrap" class="ft00">{{$shipment->code}}</p>
                    <p style="position:absolute;top:90px;left:43px;white-space:nowrap" class="ft01"><b>Recibo:&#160;{{$shipment->code}}</b></p>
                    <p style="position:absolute;top:134px;left:43px;white-space:nowrap" class="ft02"><b>Agente&#160;{{$agency->name}}&#160; Direccion: {{$agency->address}} Tlf:&#160;{{$agency->country_code.' '.$agency->responsible_mobile }}&#160;-</b></p>
                    <p style="position:absolute;top:156px;left:43px;white-space:nowrap" class="ft03">País Origen:&#160;{{$country->name}}</p>
                    <p style="position:absolute;top:179px;left:43px;white-space:nowrap" class="ft03">Remitente:&#160;{{$client->name}}</p>
                    <p style="position:absolute;top:201px;left:43px;white-space:nowrap" class="ft03">ID Remitente:&#160;{{$client->national_id}}</p>
                    <p style="position:absolute;top:224px;left:43px;white-space:nowrap" class="ft03">Ciudad:&#160;{{$client_address->state->name}}</p>
                    <p style="position:absolute;top:246px;left:43px;white-space:nowrap" class="ft03">Dirección:&#160;{{$client_address->address}}</p>
                    <p style="position:absolute;top:269px;left:43px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$client->country_code.' '.$client->responsible_mobile}}</p>
                    <p style="position:absolute;top:291px;left:43px;white-space:nowrap" class="ft03">Agencia Destino:&#160;{{$area->name}}</p>
                    <p style="position:absolute;top:314px;left:43px;white-space:nowrap" class="ft03">Ciudad:&#160;{{$state_to->name}}</p>
                    <p style="position:absolute;top:336px;left:43px;white-space:nowrap" class="ft03">Dirección:&#160;{{$area->address}}</p>
                    <p style="position:absolute;top:353px;left:43px;white-space:nowrap" class="ft03">Zip: {{$area->postal_code}}</p>
                    <p style="position:absolute;top:370px;left:43px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$area->phone}}</p>
                    <p style="position:absolute;top:420px;left:43px;white-space:nowrap" class="ft04"><b>ENVÍO PAGADO</b></p>
                    <p style="position:absolute;top:420px;left:325px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:168px;left:417px;white-space:nowrap" class="ft03">País Destino:&#160;{{$country_to->name}}</p>
                    <p style="position:absolute;top:190px;left:417px;white-space:nowrap" class="ft03">Destinatario:&#160;{{$reciver->name}}</p>
                    <p style="position:absolute;top:213px;left:417px;white-space:nowrap" class="ft03">ID Destinatario:&#160;{{$reciver->document}}</p>
                    <p style="position:absolute;top:235px;left:417px;white-space:nowrap" class="ft03">Ciudad:&#160;{{$state_to->name}}</p>
                    <p style="position:absolute;top:258px;left:417px;white-space:nowrap" class="ft03">Dirección:&#160;{{$reciver->reciver_address}}</p>
                    <p style="position:absolute;top:280px;left:417px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$reciver->country_code.$reciver->receiver_mobile}} </p>
                    <p style="position:absolute;top:303px;left:417px;white-space:nowrap" class="ft03">Fecha:&#160;{{$shipment->shipping_date. ' '. $shipment->collection_time}}</p>
                    <p style="position:absolute;top:325px;left:417px;white-space:nowrap" class="ft03">Unidad:&#160;Paquete de {{$shipment->total_weight}} libras</p>
                    <p style="position:absolute;top:350px;left:417px;white-space:nowrap" class="ft03">Zip:&#160;{{$reciver->postal_code}}</p>
                    <p style="position:absolute;top:370px;left:417px;white-space:nowrap" class="ft03">Contiene:&#160;{{$shipment_package->description}}</p>
                    <p style="position:absolute;top:420px;left:417px;white-space:nowrap" class="ft04"><b>PARA AGENCIA</b></p>
                    <p style="position:absolute;top:420px;left:614px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:165px;left:780px;white-space:nowrap" class="ft03">Cantidad:&#160;{{$costos['num_piezas']}}</p>
                    <p style="position:absolute;top:188px;left:780px;white-space:nowrap" class="ft03">Peso(Lbs):&#160;{{$shipment->total_weight}}</p>
                    <p style="position:absolute;top:210px;left:780px;white-space:nowrap" class="ft03">Precio:&#160;{{$costos['total_final']}}</p>
                    <p style="position:absolute;top:233px;left:780px;white-space:nowrap" class="ft03">SUBTOTAL:&#160;{{$costos['subtotal']}}</p>
                    <p style="position:absolute;top:255px;left:780px;white-space:nowrap" class="ft03">Valor Asegurado:&#160;{{$costos['fob_v']}}</p>
                    <p style="position:absolute;top:278px;left:780px;white-space:nowrap" class="ft03">Iva: &#160;{{$costos['iva']}}</p>
                    <p style="position:absolute;top:300px;left:780px;white-space:nowrap" class="ft03">Cargo Seguro:&#160;{{$costos['cargo_seguro']}}</p>
                    <p style="position:absolute;top:323px;left:780px;white-space:nowrap" class="ft03">Cargo Aduana:&#160;{{$costos['cargo_guia']}}</p>
                    <p style="position:absolute;top:345px;left:780px;white-space:nowrap" class="ft03">Otros:&#160;{{$costos['otros']}}</p>
                    <p style="position:absolute;top:368px;left:780px;white-space:nowrap" class="ft03">Impuestos:&#160;{{$costos['impuestos']}}</p>
                    <p style="position:absolute;top:404px;left:780px;white-space:nowrap" class="ft03">TOTAL:</p>
                    <p style="position:absolute;top:404px;left:845px;white-space:nowrap" class="ft05"><b>&#160;</b></p>
                    <p style="position:absolute;top:404px;left:827px;white-space:nowrap" class="ft03">&#160;{{$costos['total_final']}}</p>
                    <p style="position:absolute;top:426px;left:780px;white-space:nowrap" class="ft03">Valor Declarado:&#160;{{$costos['fob_v']}} $</p>
                    <p style="position:absolute;top:453px;left:43px; width:110%;line-height: 15px;font-size:11px;" class="ft03 text-justify" >En caso de pérdida si no está asegurado KISAEXPRESS S.A.S pagará $20 por paquete o el valor del envío. EL seguro cubre pérdida total, no daños o roturas. El
                   remitente es responsable del contenido del paquete con la etiqueta que no envía artículos ilegales: dinero, cheques, armas de fuego, material inflamable o
                    peligroso de dispositivos explosivos.  El remitente se dedica a la búsqueda del paquete. Por la presente verifico que acepté firmar este contrato de envío con
                    KISAEXPRESS S.A.S para enviar este paquete de Estados Unidos a Ecuador. Soy responsable del contenido de este envío. Acepto las condiciones de esta factura</p>
                    <p style="position:absolute;top:500px;left:43px; width:110%;line-height: 15px;font-size:11px;" class="ft03 text-justify">If it is lost whitout insurance KISAEXPRESS S.A.S will pay $20 per Pkg of the cost of the shippment. Shippers assumes all risk because he packed himself the package.
              Shipper is liable for the contains of the package decalred is not shipping any illegal items: money, checks, firearms, flammable or hazardouz material of explosive
                   devices. Shipper concents to a search of the package. Hereby verify that i agreed to sign this shipping contract whit KISAEXPRESS S.A.S to send this package from Usa
   to Ecuador I am responsable for the contents of this shippment. I agree the conditions of this invoice</p>
                    <p style="position:absolute;top:645px;left:296px;white-space:nowrap" class="ft00">&#160;</p>
                    @if($shipment->barcode != null)
                    @php
                        echo '<img style="position:absolute;top:666px;left:290px;white-space:nowrap" class="ft08" src="data:image/png;base64,' . $d->getBarcodePNG($shipment->code, "C128") . '" alt="barcode"   />';
                    @endphp
                @endif

                    <p style="position:absolute;top:604px;left:138px;white-space:nowrap" class="ft03">-----------------------------------------</p>
                    <p style="position:absolute;top:611px;left:180px;white-space:nowrap" class="ft03">Firma cliente</p>

                    <p style="position:absolute;top:604px;left:738px;white-space:nowrap" class="ft03">-----------------------------------------</p>
                    <p style="position:absolute;top:615px;left:780px;white-space:nowrap" class="ft03">Firma agente</p>

                    <p style="position:absolute;top:700px;left:370px;white-space:nowrap" class="ft00">{{$shipment->code}}</p>
                    <p style="position:absolute;top:742px;left:43px;white-space:nowrap" class="ft02"><b>Origen</b></p>
                    <p style="position:absolute;top:780px;left:43px;white-space:nowrap" class="ft03">País:&#160;{{$country->name}}</p>
                    <p style="position:absolute;top:801px;left:43px;white-space:nowrap" class="ft03">Remitente:&#160;{{$client->name}}</p>
                    <p style="position:absolute;top:823px;left:43px;white-space:nowrap" class="ft03">Identificación:&#160;{{$client->national_id}}</p>
                    <p style="position:absolute;top:844px;left:43px;white-space:nowrap" class="ft03">Ciudad:&#160;{{$state->name}}</p>
                    <p style="position:absolute;top:866px;left:43px;white-space:nowrap" class="ft03">Dirección:&#160;{{$client_address->address}}</p>
                    <p style="position:absolute;top:887px;left:43px;white-space:nowrap" class="ft03">Zip:&#160;{{$client_address->area->postal_code ?? ""}}</p>
                    <p style="position:absolute;top:908px;left:43px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$client->country_code.' '.$client->responsible_mobile}}</p>
                    <p style="position:absolute;top:902px;left:296px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:742px;left:380px;white-space:nowrap" class="ft02"><b>Destino</b></p>
                    <p style="position:absolute;top:780px;left:380px;white-space:nowrap" class="ft03">País:&#160;{{$country_to->name}}</p>
                    <p style="position:absolute;top:801px;left:380px;white-space:nowrap" class="ft03">Destinatario:&#160;{{$reciver->name}}</p>
                    <p style="position:absolute;top:823px;left:380px;white-space:nowrap" class="ft03">Identificación:&#160;{{$reciver->document}}</p>
                    <p style="position:absolute;top:844px;left:380px;white-space:nowrap" class="ft03">Ciudad:&#160;{{$state_to->name}}</p>
                    <p style="position:absolute;top:866px;left:380px;white-space:nowrap" class="ft03">Dirección:&#160;{{$reciver->reciver_address}}</p>
                    <p style="position:absolute;top:887px;left:380px;white-space:nowrap" class="ft03">Zip:&#160;{{$reciver->postal_code}}</p>
                    <p style="position:absolute;top:908px;left:380px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$reciver->country_code.$reciver->receiver_mobile}}</p>
                    <p style="position:absolute;top:941px;left:84px;white-space:nowrap" class="ft03">Libras</p>
                    <p style="position:absolute;top:962px;left:96px;white-space:nowrap" class="ft03">{{$shipment->total_weight}}</p>
                    <p style="position:absolute;top:956px;left:155px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:941px;left:206px;white-space:nowrap" class="ft03">Kilos</p>
                    <p style="position:absolute;top:962px;left:206px;white-space:nowrap" class="ft03">{{ number_format((float)$shipment->total_weight*0.453592,2,'.','') }}</p>
                    <p style="position:absolute;top:956px;left:274px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:941px;left:320px;white-space:nowrap" class="ft03">Piezas</p>
                    <p style="position:absolute;top:962px;left:332px;white-space:nowrap" class="ft03">{{$costos['num_piezas']}}</p>
                    <p style="position:absolute;top:956px;left:392px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:941px;left:429px;white-space:nowrap" class="ft03">Valor FOB</p>
                    <p style="position:absolute;top:962px;left:448px;white-space:nowrap" class="ft03">{{$costos['fob_v']}}</p>
                    <p style="position:absolute;top:997px;left:43px;white-space:nowrap" class="ft03">Agencia Origen:&#160;{{$agency->name}}</p>
                    <p style="position:absolute;top:1019px;left:43px;white-space:nowrap" class="ft03">Agencia Destino:&#160;{{$area->name}}</p>
                    <p style="position:absolute;top:1040px;left:43px;white-space:nowrap" class="ft03">Ciudad Destino:&#160;{{$datos}}</p>
                    <p style="position:absolute;top:1071px;left:43px;white-space:nowrap" class="ft03">Teléfonos:&#160;{{$area->phone}}</p>
                    <p style="position:absolute;top:1093px;left:43px;white-space:nowrap" class="ft03">Contenido:&#160;{{$shipment_package->description}}</p>
                    <p style="position:absolute;top:1086px;left:409px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:1136px;left:248px;white-space:nowrap" class="ft04"><b>{{$area->name}}</b></p>
                    <p style="position:absolute;top:1165px;left:271px;white-space:nowrap" class="ft04"><b>{{$shipment->code}}</b></p>
                    <p style="position:absolute;top:1194px;left:204px;white-space:nowrap" class="ft04"><b>{{$shipment->shipping_date. ' '. $shipment->collection_time}}</b></p>
                    <p style="position:absolute;top:1195px;left:607px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:1195px;left:694px;white-space:nowrap" class="ft00">&#160;</p>
                    <p style="position:absolute;top:890px;left:694px;white-space:nowrap" class="ft06"><b>ENVÍO PAGADO</b></p>
                    <p style="position:absolute;top:920px;left:694px;white-space:nowrap" class="ft06"><b>PARA AGENCIA</b></p>
                    {{-- <p style="position:absolute;top:18px;left:53px;white-space:nowrap" class="ft07"></p> --}}
                    {{-- <p style="position:absolute;top:18px;left:68px;white-space:nowrap" class="ft08">&#160;Imprimir</p> --}}

                    @if($shipment->barcode != null)
                        @php
                            echo '<img style="position:absolute;top:35px;left:419px;white-space:nowrap" class="ft08" src="data:image/png;base64,' . $d->getBarcodePNG($shipment->code, "C128") . '" alt="barcode"   />';
                        @endphp
                    @endif

                    </div>

                <!-- end: Invoice header-->
                <!-- begin: Invoice body-->

        </div>
        <!-- end::Card-->
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->
@endsection

{{-- Inject styles --}}
@section('styles')
<style media="print">
    .no-print, div#kt_header_mobile, div#kt_header, div#kt_footer{
        display: none;
    }




</style>

<style>

p {margin: 0; padding: 0;
    font-size: 10px;s
    }	.ft00{font-size:18px;font-family:AAAAAA+Tahoma;color:#000000;}
	.ft01{font-size:21px;font-family:BAAAAA+Tahoma;color:#000000;}
	.ft02{font-size:14px;font-family:BAAAAA+Tahoma;color:#000000;}
	.ft03{font-size:14px;font-family:AAAAAA+Tahoma;color:#000000;}
	.ft04{font-size:18px;font-family:BAAAAA+Tahoma;color:#000000;}
	.ft05{font-size:14px;font-family:BAAAAA+Tahoma;color:#000000;}
	.ft06{font-size:36px;font-family:BAAAAA+Tahoma;color:#000000;}
	.ft07{font-size:15px;font-family:CAAAAA+FontAwesome5FreeSolid;color:#ababab;}
	.ft08{font-size:15px;font-family:DAAAAA+ArialMT;color:#ababab;}

</style>

@endsection

{{-- Inject Scripts --}}
@section('scripts')
<script>
    window.onload = function() {
        setTimeout(function () {
            javascript:window.print();
        }, 300);
    };
</script>
@endsection
