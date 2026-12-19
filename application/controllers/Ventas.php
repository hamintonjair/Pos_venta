<?php
defined('BASEPATH') OR exit('No direct script access allowed');   


class Ventas extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['activo'])) {
            header('Location: ' . base_url());
            exit;
        }
        $this->load->model('VentasModel');
        $this->load->model('DashboardModel');
    }
    //VISTA DASHBOARD

    public function vista_usuario() {

        $id_user = $_SESSION['id_usuario'];
        $verificar = $this->DashboardModel->verificarPermisos( $id_user, 'nueva_venta' );
        $caja_abierta = $this->VentasModel->verificarCaja( $id_user );
        
        if ( !empty( $verificar ) || $id_user == 1 ) {
            if ( empty( $caja_abierta ) ) {
                // Mostrar modal de caja cerrada
                $this->load->view('layouts/Templates/header_admin');
                $this->load->view('layouts/Templates/nav_admin');
                $this->load->view('layouts/Ventas/modal_caja_cerrada');
                $this->load->view('layouts/Templates/footer_admin');
            } else {
                 $data['productos'] = $this->VentasModel->getProducto();  
                 $this->load->view('layouts/Templates/header_admin');
                 $this->load->view('layouts/Templates/nav_admin');
                 $this->load->view('layouts/Templates/body');
                 $this->load->view('layouts/Ventas/venta', $data);
                 $this->load->view('layouts/Templates/footer_admin');  
            }
        } else {
            echo '<script>window.location.href="'.base_url().'Errors/permisos"</script>';	
        }
       
    }
    //buscar código
    public function buscarVenta( $cod = null ) {
    
        if($cod == null)
        {
            $msg = ( array( 'modificado'=>false, 'post' => 'Producto no existe.' ) );
        }else{
            $codigo = urldecode($cod);
        
            // var_dump( $codigo );exit;
            if(is_numeric($cod) == true){

                $data = $this->VentasModel->getProCod($cod);
            }else{
                $data = $this->VentasModel->getProCod($codigo);
            }

            if ( $data ) {
                if ( $data[0]->cantidad == 0 ) {
                    $msg = ( array( 'modificado'=> false, 'post' => 'Producto agotado.' ) );

                }
                if ( $data[0]->cantidad > 0 ) {
                    $msg = $data;
                }
            } else {
                $msg = ( array( 'modificado'=>false, 'post' => 'Producto no existe.' ) );
            }
        }
       
        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();
    }
    //buscar cliente por nombre
    public function buscarCliente( $cedula ) {
        $data = $this->VentasModel->getCliente( $cedula );
        echo json_encode( $data, JSON_UNESCAPED_UNICODE );
        die();

    }
    //ingresar detalles ventas

    public function ingresar() {

        $id = $this->input->post('id');
        $datos = $this->VentasModel->getProductos( $id );
        $id_producto = $datos[0]->id;
        $id_usuario = $_SESSION['id_usuario'];
        $precio = $datos[0]->precio_venta;
        $cantidad = $this->input->post('cantidad');
        $iva = $datos[0]->iva;   
        $subTotal =   $precio *  $cantidad;
        $subIva = ($subTotal * $iva ) / 100 ;
        $total =    $subIva  +  $subTotal ;  

        if ( $datos[0]->cantidad >= $cantidad ) {

            $comprobar = $this->VentasModel->consultarDetalle( $id_producto, $id_usuario );

            if ( empty( $comprobar ) ) {

                $sub_total = $precio * $cantidad;
                $data = $this->VentasModel->registrarDetalles( $id_producto, $id_usuario, $precio, $cantidad, $iva, $total  );

                if ( $data == 'modificado' ) {
                    $msg = ( array( 'modificado'=> true, 'post' => 'Producto agregado.' ) );

                } else {
                    $msg = ( array( 'error'=>false, 'post' => 'Error al ingresar el producto.' ) );
                }
            } else {
                // $total_cantidad = $comprobar->cantidad+ $cantidad;
                $sub_total = $cantidad * $precio;
                $data = $this->VentasModel->actualizarDetalles( $precio, $cantidad, $iva, $total , $id_producto, $id_usuario );

                if ( $data == 'modificado' ) {
                    $msg = ( array( 'actualizado'=> true, 'post' => 'Se actualizó la cantidad.' ) );

                } else {
                    $msg = ( array( 'error'=>false, 'post' => 'Error al actualizar la cantidad.' ) );
                }
            }

        } else {
            $cantidad = $datos[0]->cantidad;
            $msg = ( array( 'error'=>false, 'post' => "Cantidad actual $cantidad" ) );
        }

        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();
    }
    //listar los productos al detalle

    public function listar() {

        $id_usuario = $_SESSION['id_usuario'];
        $data['detalle'] = $this->VentasModel->getDetalle( $id_usuario );

        $data['total_pagar'] = $this->VentasModel->calcularVenta( $id_usuario );
        echo json_encode( $data, JSON_UNESCAPED_UNICODE );
        die();
    }
    //eliminar productos del detalle

    public function delete( int $id ) {

        $data = $this->VentasModel->deleteDetalle( $id );

        if ( $data == 'modificado' ) {
            $msg = ( array( 'modificado'=> true, 'post' => 'Producto eliminado.' ) );

        } else {
            $msg = ( array( 'modificado'=>false, 'post' => 'Error al eliminar el producto.' ) );
        }
        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();

    }
    //cambio
    public function ingresarCambio(){

        $efectivos = $this->input->post('efectivos');        
        $data = $this->VentasModel->getDetalles();
        $sub_total = $data[0]->total;

     
        if( $efectivos < $sub_total){
            $msg = ( array( 'modificado'=>false, 'msg' => 'Error el valor debe ser mayor a la compra.' ) );
                   
        }else{
           $_SESSION['cambio'] = $total = $efectivos - $sub_total;
           $_SESSION['pago'] = $efectivos ;
           $msg = ( array( 'modificado'=> true, 'post' => 'Exitoso.' ) );
        }  
        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();       
    }
    //registrar compra

    public function registrarVenta() {
       
        $id_usuario = $_SESSION['id_usuario'];
        $verificar = $this->VentasModel->verificarCaja( $id_usuario );
    
        if (empty( $verificar) ) {
            $result = ( array( 'modificado'=>false, 'post' => 'La caja está cerrada.' ) );

        }else{
            $cliente = $this->input->post('ID');

            $total = $this->VentasModel->calcularVenta( $id_usuario );

         
            $total_venta = !empty($total) && isset($total[0]->total) ? (float) $total[0]->total : 0;
            $pago = isset($_SESSION['pago']) && $_SESSION['pago'] !== '' ? (float) $_SESSION['pago'] : (float) $this->input->post('efectivos');
            $cambio = isset($_SESSION['cambio']) && $_SESSION['cambio'] !== '' ? (float) $_SESSION['cambio'] : max(0, $pago - $total_venta);
            if (empty($cliente)) {
                $cliente = 1;
            }
            $data = $this->VentasModel->registrarVenta($id_usuario, $total_venta, $cliente, $pago, $cambio);
    
            if ( $data == 'modificado' ) {
                $detalle = $this->VentasModel->getDetalle( $id_usuario );
                //traer el id compra
                $id_venta = $this->VentasModel->id_Venta();
                foreach ( $detalle as $row ) {
                    $iva = $row->iva;
                    $cantidad = $row->cantidad;
                    $descuento = $row->descuento;
                    $precio = $row->precio;
                    $id_prod = $row->id_producto;                 

                    $subTotal =   $precio *  $cantidad;
                    $subIva = ($subTotal * $iva ) / 100 ;
                    $sub_total =    $subIva  +  $subTotal ;  

                    $this->VentasModel->registrarDetalleVenta( $id_venta[0]->id, $id_prod, $cantidad, $iva,  $descuento, $precio, $sub_total );
                    $stock_actual = $this->VentasModel->getProductos( $id_prod );
                    $stock =  $stock_actual[0]->cantidad - $cantidad;
                    $this->VentasModel->actualizarStock( $stock, $id_prod );
                }
                $vaciar = $this->VentasModel->vaciarDetalle( $id_usuario );
                if ( $vaciar == 'modificado' ) {
                    $result = ( array( 'modificado'=> true, 'post' => 'Venta realizada.',  'id_venta' => $id_venta[0]->id) );
                }else{
                    $result = ( array( 'modificado'=> false, 'post' => 'no se proceso la venta.',  'id_venta' => $id_venta[0]->id) );

                }
            } else {
                $result = ( array( 'modificado'=>false, 'post' => 'Error al realizar la venta.' ) );
            }
        }

        echo json_encode( $result, JSON_UNESCAPED_UNICODE );
        die();
    }
    public function imprimirPDF($id){
        if ($_SESSION['impresora'] == '80mm') {
            $this->generarPDF80mm($id);
        } else {
            $this->generarPDF($id);
        }


    }
        private function _resolverLogoPdf($empresa) {
        if (!empty($empresa) && !empty($empresa[0]->logo)) {
            $logoData = $empresa[0]->logo;
            if (preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/i', $logoData, $m)) {
                $ext = strtolower($m[1]) === 'png' ? 'png' : 'jpg';
                $type = $ext === 'png' ? 'PNG' : 'JPEG';
                $tmp = tempnam(sys_get_temp_dir(), 'pos_logo_') . '.' . $ext;
                $bin = base64_decode($m[2]);
                if ($bin !== false && file_put_contents($tmp, $bin) !== false) {
                    return array('path' => $tmp, 'type' => $type, 'temp' => true);
                }
            }
        }
        $candidates = array(
            FCPATH . 'assets/img/logo.png',
            FCPATH . 'Assets/img/logo.png'
        );
        foreach ($candidates as $c) {
            if (file_exists($c)) {
                return array('path' => $c, 'type' => 'PNG', 'temp' => false);
            }
        }
        return null;
    }

    //generar pdf carta
    public function generarPDF( $id_venta ) {
        $empresa = $this->VentasModel->getEmpresa();
        $id_usuario = $_SESSION['id_usuario'];
        $usuario = $this->VentasModel->getUsuario( $id_usuario );
        $productos = $this->VentasModel->getVenta( $id_venta );

        require_once(APPPATH . 'libraries/fpdf/fpdf.php');

        $pdf = new FPDF( 'P', 'mm', 'letter', true );
        $pdf->SetMargins( 15, 15, 15 );
        $pdf->SetAutoPageBreak( true, 18 );
        $pdf->AddPage( 'PORTRAIT', 'letter' );
        $pdf->SetTitle( 'Factura de Venta #' . $id_venta );

        // Encabezado superior moderno
        $pdf->SetFillColor( 37, 99, 235 );
        $pdf->Rect( 0, 0, 216, 36, 'F' );

        $logoInfo = $this->_resolverLogoPdf($empresa);
        if ($logoInfo) {
            $pdf->SetFillColor( 255, 255, 255 );
            $pdf->Rect( 15, 6, 24, 24, 'F' );
            $pdf->Image( $logoInfo['path'], 16.5, 7.5, 21, 21, $logoInfo['type'] );
        }

        $pdf->SetY( 8 );
        $pdf->SetFont( 'Arial', 'B', 19 );
        $pdf->SetTextColor( 255, 255, 255 );
        $pdf->Cell( 0, 8, utf8_decode( 'FACTURA DE VENTA' ), 0, 1, 'C' );

        $pdf->SetFont( 'Arial', 'B', 11 );
        $pdf->Cell( 0, 6, utf8_decode( $empresa[0]->nombre ), 0, 1, 'C' );

        $pdf->SetFont( 'Arial', '', 9.5 );
        $pdf->Cell( 0, 5, utf8_decode( $empresa[0]->ciudad ), 0, 1, 'C' );

        // Extraer metadatos de la venta
        $fecha = '';
        $nombreCliente = '';
        $estado = 1;
        $pagado = 0;
        $cambio = 0;
        foreach ( $productos['registro'] as $row ) {
            $fecha = $row->fecha;
            $nombreCliente = $row->nombre;
            $estado = $row->estado;
            $pagado = (float) $row->pagado;
            $cambio = (float) $row->cambio;
        }

        $pdf->SetY( 42 );
        $pdf->SetTextColor( 30, 30, 30 );

        // Dos columnas: Datos de Empresa (izq) y Datos de Factura (der)
        $yTop = $pdf->GetY();

        // Caja izquierda: Empresa
        $pdf->SetFillColor( 248, 249, 250 );
        $pdf->SetDrawColor( 220, 224, 228 );
        $pdf->Rect( 15, $yTop, 92, 34, 'DF' );

        $pdf->SetXY( 18, $yTop + 2 );
        $pdf->SetFont( 'Arial', 'B', 10 );
        $pdf->SetTextColor( 37, 99, 235 );
        $pdf->Cell( 86, 5, utf8_decode( 'DATOS DE LA EMPRESA' ), 0, 1, 'L' );
        $pdf->SetTextColor( 40, 40, 40 );

        $empRows = array(
            array('NIT:', $empresa[0]->nit . '  |  Reg: ' . $empresa[0]->regimen),
            array('Resolución:', $empresa[0]->resolucion),
            array('Teléfono:', $empresa[0]->telefono),
            array('Dirección:', $empresa[0]->direccion)
        );
        foreach ($empRows as $er) {
            $pdf->SetX( 18 );
            $pdf->SetFont( 'Arial', 'B', 8.5 );
            $pdf->Cell( 21, 5.5, utf8_decode($er[0]), 0, 0, 'L' );
            $pdf->SetFont( 'Arial', '', 8.5 );
            $pdf->Cell( 65, 5.5, utf8_decode($er[1]), 0, 1, 'L' );
        }

        // Caja derecha: Venta
        $pdf->SetFillColor( 248, 249, 250 );
        $pdf->Rect( 111, $yTop, 90, 34, 'DF' );

        $pdf->SetXY( 114, $yTop + 2 );
        $pdf->SetFont( 'Arial', 'B', 10 );
        $pdf->SetTextColor( 37, 99, 235 );
        $pdf->Cell( 84, 5, utf8_decode( 'DETALLE DE FACTURA #' . $id_venta ), 0, 1, 'L' );
        $pdf->SetTextColor( 40, 40, 40 );

        $estadoTxt = ($estado == 0) ? 'Anulado' : 'Completado';
        $ventaRows = array(
            array('Fecha:', date('d/m/Y H:i', strtotime($fecha))),
            array('Cajero:', $usuario[0]->nombre),
            array('Cliente:', $nombreCliente),
            array('Estado:', $estadoTxt)
        );
        foreach ($ventaRows as $vr) {
            $pdf->SetX( 114 );
            $pdf->SetFont( 'Arial', 'B', 8.5 );
            $pdf->Cell( 18, 5.5, utf8_decode($vr[0]), 0, 0, 'L' );
            $pdf->SetFont( 'Arial', '', 8.5 );
            $pdf->Cell( 66, 5.5, utf8_decode($vr[1]), 0, 1, 'L' );
        }

        $pdf->SetY( $yTop + 40 );

        // Tabla de productos (ancho total: 186mm)
        // Cant(14) + Desc(76) + IVA(16) + Desc%(16) + Unit(32) + Total(32) = 186mm
        $pdf->SetFillColor( 37, 99, 235 );
        $pdf->SetTextColor( 255, 255, 255 );
        $pdf->SetDrawColor( 37, 99, 235 );
        $pdf->SetFont( 'Arial', 'B', 9 );

        $pdf->Cell( 14, 7.5, 'Cant', 1, 0, 'C', true );
        $pdf->Cell( 76, 7.5, utf8_decode('Descripción'), 1, 0, 'L', true );
        $pdf->Cell( 16, 7.5, 'IVA', 1, 0, 'C', true );
        $pdf->Cell( 16, 7.5, 'Desc.', 1, 0, 'C', true );
        $pdf->Cell( 32, 7.5, 'P. Unitario', 1, 0, 'R', true );
        $pdf->Cell( 32, 7.5, 'Subtotal', 1, 1, 'R', true );

        $Total = 0;
        $totalIva = 0;
        $descuentos = 0;
        $zebra = false;

        $pdf->SetFont( 'Arial', '', 9 );
        $pdf->SetTextColor( 35, 35, 35 );
        $pdf->SetDrawColor( 220, 224, 228 );

        foreach ( $productos['registro'] as $row ) {
            $lineaBase = (float) $row->precio * (float) $row->cantidad;
            $lineaIva = ($lineaBase * (float) $row->iva) / 100;
            $lineaConIva = $lineaBase + $lineaIva;
            $lineaDesc = ($lineaConIva * (float) $row->descuento) / 100;
            $lineaTotal = $lineaConIva - $lineaDesc;

            $Total += $lineaBase;
            $totalIva += $lineaIva;
            $descuentos += $lineaDesc;

            $fill = $zebra;
            $zebra = !$zebra;
            $pdf->SetFillColor( 243, 247, 254 );

            $xStart = $pdf->GetX();
            $yStart = $pdf->GetY();

            // Medir altura de descripción
            $pdf->SetXY( $xStart + 14, $yStart );
            $pdf->MultiCell( 76, 6, utf8_decode( $row->descripcion ), 1, 'L', $fill );
            $rowH = max( 6, $pdf->GetY() - $yStart );

            $pdf->SetXY( $xStart, $yStart );
            $pdf->Cell( 14, $rowH, $row->cantidad, 1, 0, 'C', $fill );
            $pdf->SetXY( $xStart + 90, $yStart );
            $pdf->Cell( 16, $rowH, $row->iva . '%', 1, 0, 'C', $fill );
            $pdf->Cell( 16, $rowH, ((float)$row->descuento > 0 ? $row->descuento . '%' : '-'), 1, 0, 'C', $fill );
            $pdf->Cell( 32, $rowH, '$' . number_format( $row->precio, 0 ), 1, 0, 'R', $fill );
            $pdf->Cell( 32, $rowH, '$' . number_format( $lineaTotal, 0 ), 1, 1, 'R', $fill );
            $pdf->SetY( $yStart + $rowH );
        }

        $totalPagar = ($Total + $totalIva) - $descuentos;
        $pdf->Ln( 6 );

        // Resumen alineado a la derecha
        $pdf->SetX( 121 );
        $pdf->SetFont( 'Arial', '', 9.5 );
        $pdf->SetFillColor( 248, 249, 250 );
        $pdf->Cell( 42, 6.5, 'Sub Total:', 1, 0, 'R', true );
        $pdf->Cell( 38, 6.5, '$' . number_format( $Total, 0 ), 1, 1, 'R', true );

        $pdf->SetX( 121 );
        $pdf->Cell( 42, 6.5, 'IVA:', 1, 0, 'R', true );
        $pdf->Cell( 38, 6.5, '$' . number_format( $totalIva, 0 ), 1, 1, 'R', true );

        $pdf->SetX( 121 );
        $pdf->Cell( 42, 6.5, 'Descuento Total:', 1, 0, 'R', true );
        $pdf->Cell( 38, 6.5, '-$' . number_format( $descuentos, 0 ), 1, 1, 'R', true );

        $pdf->SetX( 121 );
        $pdf->SetFont( 'Arial', 'B', 11.5 );
        $pdf->SetFillColor( 37, 99, 235 );
        $pdf->SetTextColor( 255, 255, 255 );
        $pdf->Cell( 42, 8.5, 'TOTAL A PAGAR:', 1, 0, 'R', true );
        $pdf->Cell( 38, 8.5, '$' . number_format( $totalPagar, 0 ), 1, 1, 'R', true );

        $pdf->SetTextColor( 35, 35, 35 );
        $pdf->SetFont( 'Arial', 'B', 9.5 );
        $pdf->SetX( 121 );
        $pdf->SetFillColor( 236, 253, 245 );
        $pdf->Cell( 42, 6.5, 'Pagado:', 1, 0, 'R', true );
        $pdf->Cell( 38, 6.5, '$' . number_format( $pagado, 0 ), 1, 1, 'R', true );

        $pdf->SetX( 121 );
        $pdf->SetFillColor( 254, 242, 242 );
        $pdf->Cell( 42, 6.5, 'Cambio:', 1, 0, 'R', true );
        $pdf->Cell( 38, 6.5, '$' . number_format( $cambio, 0 ), 1, 1, 'R', true );

        // Pie de página
        $pdf->Ln( 12 );
        $pdf->SetFont( 'Arial', 'B', 11 );
        $pdf->SetTextColor( 37, 99, 235 );
        $pdf->Cell( 0, 6, utf8_decode( '¡Gracias por su compra!' ), 0, 1, 'C' );

        if (!empty($empresa[0]->mensaje)) {
            $pdf->SetFont( 'Arial', 'I', 9.5 );
            $pdf->SetTextColor( 90, 90, 90 );
            $pdf->MultiCell( 0, 5, utf8_decode( $empresa[0]->mensaje ), 0, 'C' );
        }
        $pdf->Ln( 2 );
        $pdf->SetFont( 'Arial', '', 8 );
        $pdf->SetTextColor( 140, 140, 140 );
        $pdf->Cell( 0, 4, utf8_decode( 'Documento soporte de venta sin valor fiscal' ), 0, 1, 'C' );

        if ($logoInfo && !empty($logoInfo['temp']) && file_exists($logoInfo['path'])) {
            @unlink($logoInfo['path']);
        }
        $pdf->Output();
    }

    public function generarPDF80mm($id_venta) {
        $empresa = $this->VentasModel->getEmpresa();
        $id_usuario = $_SESSION['id_usuario'];
        $usuario = $this->VentasModel->getUsuario($id_usuario);
        $productos = $this->VentasModel->getVenta($id_venta);

        require_once(APPPATH . 'libraries/fpdf/fpdf.php');

        // Altura dinámica aproximada para que no sobre ni falte espacio
        $numItems = isset($productos['count']) ? (int) $productos['count'] : count($productos['registro']);
        $pageHeight = max(175, 130 + ($numItems * 12));

        $pdf = new FPDF('P', 'mm', array(80, $pageHeight), true);
        $pdf->SetMargins(4, 4, 4);
        $pdf->SetAutoPageBreak(true, 8);
        $pdf->AddPage();
        $pdf->SetTitle('Ticket de Venta #' . $id_venta);

        // 1. Banda superior
        $pdf->SetFillColor(37, 99, 235);
        $pdf->Rect(0, 0, 80, 16, 'F');
        $pdf->SetY(3.5);
        $pdf->SetFont('Arial', 'B', 10.5);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(0, 4.5, utf8_decode('FACTURA DE VENTA'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(0, 4, utf8_decode($empresa[0]->ciudad), 0, 1, 'C');

        // 2. Logo centrado
        $pdf->SetY(18);
        $logoInfo = $this->_resolverLogoPdf($empresa);
        if ($logoInfo) {
            $pdf->Image($logoInfo['path'], 32, 18.5, 16, 16, $logoInfo['type']);
            $pdf->SetY(36);
        }

        // Extraer metadatos
        $fecha = '';
        $nombreCliente = '';
        $estado = 1;
        $pagado = 0;
        $cambio = 0;
        foreach ($productos['registro'] as $row) {
            $fecha = $row->fecha;
            $nombreCliente = $row->nombre;
            $estado = $row->estado;
            $pagado = (float) $row->pagado;
            $cambio = (float) $row->cambio;
        }

        // 3. Datos de la empresa centrados
        $pdf->SetTextColor(25, 25, 25);
        $pdf->SetFont('Arial', 'B', 9.5);
        $pdf->Cell(0, 4.5, utf8_decode($empresa[0]->nombre), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(0, 3.5, utf8_decode('NIT: ' . $empresa[0]->nit . ' | Régimen: ' . $empresa[0]->regimen), 0, 1, 'C');
        if (!empty($empresa[0]->resolucion) && $empresa[0]->resolucion !== '0') {
            $pdf->Cell(0, 3.5, utf8_decode('Resolución: ' . $empresa[0]->resolucion), 0, 1, 'C');
        }
        $pdf->Cell(0, 3.5, utf8_decode('Tel: ' . $empresa[0]->telefono . ' | ' . $empresa[0]->direccion), 0, 1, 'C');

        // Separador
        $pdf->Ln(1.5);
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.35);
        $pdf->Line(4, $pdf->GetY(), 76, $pdf->GetY());
        $pdf->Ln(2);

        // 4. Datos de la venta (compacto y limpio)
        $meta = array(
            array('Factura #:', $id_venta),
            array('Fecha:', date('d/m/Y H:i', strtotime($fecha))),
            array('Cajero:', $usuario[0]->nombre),
            array('Cliente:', $nombreCliente),
            array('Estado:', ($estado == 0) ? 'Anulado' : 'Completado')
        );
        foreach ($meta as $m) {
            $pdf->SetFont('Arial', 'B', 7.5);
            $pdf->Cell(18, 4, utf8_decode($m[0]), 0, 0, 'L');
            $pdf->SetFont('Arial', '', 7.5);
            $pdf->Cell(54, 4, utf8_decode($m[1]), 0, 1, 'L');
        }

        // 5. Tabla de productos (ancho útil = 72mm: 7 + 31 + 7 + 13 + 14 = 72mm)
        $pdf->Ln(2);
        $pdf->SetFillColor(37, 99, 235);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetDrawColor(37, 99, 235);
        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('Arial', 'B', 7);

        $pdf->Cell(7, 5.5, 'Cant', 1, 0, 'C', true);
        $pdf->Cell(31, 5.5, utf8_decode('Descripción'), 1, 0, 'L', true);
        $pdf->Cell(7, 5.5, 'IVA', 1, 0, 'C', true);
        $pdf->Cell(13, 5.5, 'Unit.', 1, 0, 'R', true);
        $pdf->Cell(14, 5.5, 'Total', 1, 1, 'R', true);

        $Total = 0;
        $totalIva = 0;
        $descuentos = 0;
        $zebra = false;

        $pdf->SetFont('Arial', '', 6.8);
        $pdf->SetTextColor(30, 30, 30);
        $pdf->SetDrawColor(215, 220, 225);

        foreach ($productos['registro'] as $row) {
            $lineaBase = (float) $row->precio * (float) $row->cantidad;
            $lineaIva = ($lineaBase * (float) $row->iva) / 100;
            $lineaConIva = $lineaBase + $lineaIva;
            $lineaDesc = ($lineaConIva * (float) $row->descuento) / 100;
            $lineaTotal = $lineaConIva - $lineaDesc;

            $Total += $lineaBase;
            $totalIva += $lineaIva;
            $descuentos += $lineaDesc;

            $fill = $zebra;
            $zebra = !$zebra;
            $pdf->SetFillColor(243, 247, 254);

            $xStart = 4;
            $yStart = $pdf->GetY();

            // MultiCell para descripción sin cortes ni solapamientos
            $pdf->SetXY($xStart + 7, $yStart);
            $pdf->MultiCell(31, 4.2, utf8_decode($row->descripcion), 1, 'L', $fill);
            $rowH = max(4.5, $pdf->GetY() - $yStart);

            $pdf->SetXY($xStart, $yStart);
            $pdf->Cell(7, $rowH, $row->cantidad, 1, 0, 'C', $fill);
            $pdf->SetXY($xStart + 38, $yStart);
            $pdf->Cell(7, $rowH, $row->iva . '%', 1, 0, 'C', $fill);
            $pdf->Cell(13, $rowH, '$' . number_format($row->precio, 0), 1, 0, 'R', $fill);
            $pdf->Cell(14, $rowH, '$' . number_format($lineaTotal, 0), 1, 1, 'R', $fill);
            $pdf->SetY($yStart + $rowH);
        }

        $totalPagar = ($Total + $totalIva) - $descuentos;

        // 6. Bloque de totales alineado exactamente a los 72mm del ticket
        $pdf->Ln(3);
        $pdf->SetDrawColor(215, 220, 225);
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->SetFillColor(248, 249, 250);
        $pdf->SetTextColor(35, 35, 35);

        $pdf->Cell(42, 4.8, 'Sub Total:', 1, 0, 'R', true);
        $pdf->Cell(30, 4.8, '$' . number_format($Total, 0), 1, 1, 'R', true);

        $pdf->Cell(42, 4.8, 'IVA:', 1, 0, 'R', true);
        $pdf->Cell(30, 4.8, '$' . number_format($totalIva, 0), 1, 1, 'R', true);

        if ($descuentos > 0) {
            $pdf->Cell(42, 4.8, 'Descuento Total:', 1, 0, 'R', true);
            $pdf->Cell(30, 4.8, '-$' . number_format($descuentos, 0), 1, 1, 'R', true);
        }

        $pdf->SetFont('Arial', 'B', 9.5);
        $pdf->SetFillColor(37, 99, 235);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(42, 6.5, 'TOTAL A PAGAR:', 1, 0, 'R', true);
        $pdf->Cell(30, 6.5, '$' . number_format($totalPagar, 0), 1, 1, 'R', true);

        $pdf->SetTextColor(35, 35, 35);
        $pdf->SetFont('Arial', 'B', 7.5);
        $pdf->SetFillColor(236, 253, 245);
        $pdf->Cell(42, 4.8, 'Pagado:', 1, 0, 'R', true);
        $pdf->Cell(30, 4.8, '$' . number_format($pagado, 0), 1, 1, 'R', true);

        $pdf->SetFillColor(254, 242, 242);
        $pdf->Cell(42, 4.8, 'Cambio:', 1, 0, 'R', true);
        $pdf->Cell(30, 4.8, '$' . number_format($cambio, 0), 1, 1, 'R', true);

        $pdf->SetFillColor(248, 249, 250);
        $pdf->SetFont('Arial', '', 7.2);
        $pdf->Cell(42, 4.5, 'Cantidad de productos:', 1, 0, 'R', true);
        $pdf->Cell(30, 4.5, $productos['count'], 1, 1, 'R', true);

        // 7. Pie de ticket
        $pdf->Ln(4);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(37, 99, 235);
        $pdf->Cell(0, 4.5, utf8_decode('¡Gracias por su compra!'), 0, 1, 'C');

        if (!empty($empresa[0]->mensaje)) {
            $pdf->SetFont('Arial', 'I', 6.8);
            $pdf->SetTextColor(90, 90, 90);
            $pdf->MultiCell(0, 3.8, utf8_decode($empresa[0]->mensaje), 0, 'C');
        }
        $pdf->Ln(1);
        $pdf->SetFont('Arial', '', 6.5);
        $pdf->SetTextColor(140, 140, 140);
        $pdf->Cell(0, 3.5, utf8_decode('Válido sin valor fiscal'), 0, 1, 'C');

        if ($logoInfo && !empty($logoInfo['temp']) && file_exists($logoInfo['path'])) {
            @unlink($logoInfo['path']);
        }
        $pdf->Output();
    }

    //historial compras
    public function historialVenta() {

        $this->load->view('layouts/Templates/header_admin');
        $this->load->view('layouts/Templates/nav_admin');
        $this->load->view('layouts/Templates/body');
        $this->load->view('layouts/Ventas/historialC');
        $this->load->view('layouts/Templates/footer_admin');
    }
    //listar historial compra

    public function listar_historial() {

        $data = $this->VentasModel->getHistorialVenta();

        for ( $i = 0; $i < count( $data );
        $i++ ) {

            if ( $data[ $i ]->estado == 1 ) {
                $data[ $i ]->estado = '<span class="badge badge-success">Completado</span>';

                if($_SESSION['rol'] == 'Administrador' || $_SESSION['rol'] == 'Supervisor'){
                    $data[ $i ]->acciones= '<div>  
                    <button class="btn btn-warning" title="Anular" onclick="btnAnularV('.$data[ $i ]->id.')"><i class="fas fa-ban"></i></button>          
                    <a type="button" class="btn btn-danger" href="'.base_url().'ventas/generarPDF/'.$data[ $i ]->id.'" target="_blank"  title="PDF"><i class="fas fa-file-pdf"></i></a>
                    <a type="button" class="btn btn-danger"  href="'.base_url().'ventas/generarPDF80mm/'.$data[ $i ]->id.'" target="_blank"  title="PDF 80mm"><i class="fas fa-file-pdf"></i> 80mm</a>                            
                            
                </div>';
                }else{
                    $data[ $i ]->acciones = '<div>  
                    <button class="btn btn-warning" disabled="" title="Anular" onclick="btnAnularV('.$data[ $i ]->id.')"><i class="fas fa-ban"></i></button>          
                    <a type="button" class="btn btn-danger"  href="'.base_url().'ventas/generarPDF/'.$data[ $i ]->id.'" target="_blank"  title="PDF"><i class="fas fa-file-pdf"></i></a>                            
                    <a type="button" class="btn btn-danger"  href="'.base_url().'ventas/generarPDF80mm/'.$data[ $i ]->id.'" target="_blank"  title="PDF 80mm"><i class="fas fa-file-pdf"></i> 80mm</a>                            
                    </div>';

                }
                
            } else {
                if($_SESSION['rol'] == 'Administrador' || $_SESSION['rol'] == 'Supervisor'){
                    $data[ $i ]->estado = ' <span class="badge badge-danger">Anulado</span>';
                    $data[ $i ]->acciones = '<div>    
                    <button class="btn btn-warning" disabled="" title="Anular" onclick="btnAnularV('.$data[ $i ]->id.')"><i class="fas fa-ban"></i></button>                     
                    <a type="button" class="btn btn-danger" href="'.base_url().'ventas/generarPDF/'.$data[ $i ]->id.'" target="_blank"  title="PDF"><i class="fas fa-file-pdf"></i></a>
                    <a type="button" class="btn btn-danger"  href="'.base_url().'ventas/generarPDF80mm/'.$data[ $i ]->id.'" target="_blank"  title="PDF 80mm"><i class="fas fa-file-pdf"></i> 80mm</a>                                                        
                    </div>';
                }
                else{
                    $data[ $i ]->estado = ' <span class="badge badge-danger">Anulado</span>';
                    $data[ $i ]->acciones = '<div>  
                    <button class="btn btn-warning" disabled="" title="Anular" onclick="btnAnularV('.$data[ $i ]->id.')"><i class="fas fa-ban"></i></button>          
                    <a type="button" class="btn btn-danger"href="'.base_url().'ventas/generarPDF/'.$data[ $i ]->id.'" target="_blank"  title="PDF"><i class="fas fa-file-pdf"></i></a>
                                        <a type="button" class="btn btn-danger"  href="'.base_url().'ventas/generarPDF80mm/'.$data[ $i ]->id.'" target="_blank"  title="PDF 80mm"><i class="fas fa-file-pdf"></i> 80mm</a>                            
                            
                   </div>';

                }
            }
        }
        echo json_encode( $data, JSON_UNESCAPED_UNICODE );
        die();
    }
    //calcular descuentos

    public function calcularDescuento( $id, $desc ) {


        if ( empty( $id ) || empty( $desc ) ) {
            $msg = ( array( 'modificado'=>false, 'post' => 'Error al aplicar el producto.' ) );
        } else {
            $descAct = $this->VentasModel->verificarDescuento( $id );

            $iva = $descAct[0]->iva;   
            $precio = $descAct[0]->precio;  
            $cantidad = $descAct[0]->cantidad;  
           

            $iva = $descAct[0]->iva;   
             $descAct[0]->descuento = $desc;
             $descuento_total =  $descAct[0]->descuento;
            //sum total
            $subTotal =   $precio *  $cantidad;
            $subIva = ($subTotal * $iva) / 100 ;  
            //total
            $totalC =  ($subIva  +  $subTotal);         
            //descuento
            $total =  ($totalC * $descuento_total) / 100;  
            $totalPagar = $totalC - $total;
          
            $datos = $this->VentasModel->actualizarDescuento($descuento_total, $totalPagar, $id);
 
            if ( $datos == 'modificado' ) {
                $msg = ( array( 'modificado'=> true, 'post' => 'Descuento aplicado.' ) );

            } else {
                $msg = ( array( 'modificado'=>false, 'post' => 'Error al aplicar el producto.' ) );
            }

        }
        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();
    }
    //anular venta

    public function anularVenta( $id_ventas ) {

        $data = $this->VentasModel->getAnularVenta( $id_ventas );
        $Anular = $this->VentasModel->getAnular( $id_ventas );

        foreach ( $data as $row ) {
            $stock_actual = $this->VentasModel->getProductos( $row->id_producto);
            $stock =  $stock_actual[0]->cantidad+ $row->cantidad;

            $datos = $this->VentasModel->actualizarStock( $stock, $row->id_producto);
        }
        if ( $Anular == 'modificado' ) {
            $msg = ( array( 'modificado'=> true, 'post' => 'Venta anulada.' ) );
        } else {
            $msg = ( array( 'modificado'=> false, 'post' => 'Error al anular.' ) );
        }
        echo json_encode( $msg, JSON_UNESCAPED_UNICODE );
        die();
    }
    public function pdf( ) {

        //traer datos d ela empresa
        $desde = $this->input->post('desde');
        $hasta = $this->input->post('hasta');
        //traer datos d ela empresa
        $empresa = $this->VentasModel->getEmpresa();

        if(empty($desde) || empty($hasta)){
            $data = $this->VentasModel->getHistorialVenta();
        }else{
            $data = $this->VentasModel->getRangoFechas($desde, $hasta);
        }
        require( 'Libraries/fpdf/fpdf.php' );

        $pdf = new FPDF( 'P', 'mm', 'letter', true );
        $pdf->AddPage( 'PORTRAIT', 'letter' );
        $pdf->setMargins( 15, 30, 20, 20 );
        $pdf->setTitle( 'Reporte Venta' );
        $pdf->Image( base_url().'Assets/img/logo.png', 95, 23, 20, 20, 'png' );
        $pdf->setFillColor( 77, 182, 172 );
        $pdf->Rect( 0, 0, 220, 20, 'F' );


        $pdf->Ln( 35 );
        $pdf->SetFont( 'Arial', 'B', 14 );
        $pdf->Cell( 0, 5, 'Reporte de Ventas ', 0, 1, 'C' );
        $pdf->SetFont( 'Arial', '', 12 );
        $pdf->Cell( 0, 5, $empresa->nombre, 0, 1, 'C' );
        $pdf->Ln( 10 );
      
        $pdf->SetFont( 'Arial', 'B', 12 );
        $pdf->Cell(26, 5, 'Id', 0, 0, 'L');
        $pdf->Cell(76, 5, 'Nombre', 0, 0, 'L');
        $pdf->Cell(45, 5, 'Fecha', 0, 0, 'L');
        $pdf->Cell(39, 5, 'Total', 0, 1, 'L');


        $pdf->SetLineWidth( 1 );
        $pdf->SetDrawColor( 61, 174, 273, 1 );

        $pdf->setTextColor( 0, 0, 0 );
        $pdf->Line( 15, 70, 200, 70 );

        $pdf->Ln();

        //fondo
        $pdf->setFillColor( 240, 240, 240 );
        $pdf->SetTextColor( 40, 40, 40 );
        $pdf->SetDrawColor( 255, 255, 255 );

        $pdf->SetFont( 'Arial', '', 12 );
        foreach ( $data as $row ) {
            $pdf->Cell(26, 5, $row->id, 0, 0, 'L', 1);
            $pdf->Cell(76, 5, $row->nombre, 0, 0, 'L', 1);
            $pdf->Cell(45, 5, $row->fecha, 0, 0, 'L', 1);
            $pdf->Cell(39, 5, formatMoney(  $row->total), 0, 1, 'L', 1);
    
        }
    
        $pdf->Output();
    }

}
?>
