<main class='app-content'>
    <div class='app-title'>
        <div>
            <h1><i class='fas fa-box'></i> Configuración <small>Sistema de ventas</small>

            </h1>
        </div>
        <ul class='app-breadcrumb breadcrumb'>
            <li class='breadcrumb-item'><i class='fa fa-home fa-lg'></i></li>
            <li class='breadcrumb-item'><a href='<?php echo base_url(); ?>usuarios'>Ir a usuarios
                    <small>Sistema de ventas</small></a></li>
        </ul>
    </div>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Datos de la empresa</h4>
        </div>
        <img class="card-img-top" src="holder.js/100x180/" alt="">
        <div class="card-body">
            <form id="frmEmpresa" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nit">Nit</label>
                            <input type="hidden" id="id" name="id" class="form-control "
                                value="<?php echo $permisos[0]->id ?>">
                            <input type="text" name="nit" id="nit" class="form-control" placeholder="Nit empresa"
                                aria-describedby="helpId" value="<?php echo $permisos[0]->nit ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="regimen">Regimen</label>
                            <input type="hidden" id="id" name="id" class="form-control "
                                value="<?php echo $permisos[0]->id ?>">
                            <input type="text" name="regimen" id="regimen" class="form-control valid validText" placeholder="Regimen de la empresa"
                                aria-describedby="helpId" value="<?php echo $permisos[0]->regimen ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nombre">Nombre empresa</label>
                            <input type="text" name="nombre" id="nombre" class="form-control valid validText"
                                placeholder="Nombre empresa" aria-describedby="helpId"
                                value="<?php echo $permisos[0]->nombre ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="resolucion">Resolución DIAN</label>
                            <input type="text" name="resolucion" id="resolucion" class="form-control valid validNumber"
                                placeholder="Resolución DIAN" aria-describedby="helpId"
                                value="<?php echo $permisos[0]->resolucion ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control valid validNumber"
                                placeholder="Teléfono empresa" aria-describedby="helpId"
                                value="<?php echo $permisos[0]->telefono ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="direccion">Dirección</label>
                            <input type="text" name="direccion" id="direccion" class="form-control "
                                placeholder="Dirección de empresa" aria-describedby="helpId"
                                value="<?php echo $permisos[0]->direccion ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ciudad">Ciudad</label>
                            <input type="text" name="ciudad" id="ciudad" class="form-control"
                                placeholder="Ciudad empresa" aria-describedby="helpId"
                                value="<?php echo $permisos[0]->ciudad ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea name="mensaje" id="mensaje" class="form-control"
                                placeholder="Mensaje a mostrar en factura" 0
                                aria-describedby="helpId"><?php echo $permisos[0]->mensaje ?></textarea>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class='form-group'>
                            <label for='impresora'>Tipo de factura (<font color="red">*</font>)</label>
                            <select class='custom-select' name='impresora' id='impresora'>
                                <option value='Carta' <?php echo ($permisos[0]->tipo_Impresora === 'Carta') ? 'selected' : ''; ?>>Carta</option>
                                <option value='80mm' <?php echo ($permisos[0]->tipo_Impresora === '80mm') ? 'selected' : ''; ?>>80mm</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mensaje">Impresora actual</label>
                            (<font color="red"><?php echo $permisos[0]->tipo_Impresora ?></font>)
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="logo">Logo de la empresa (barra lateral)</label>
                            <div class="d-flex align-items-center">
                                <img id="previewLogo" src="<?php echo !empty($permisos[0]->logo) ? $permisos[0]->logo : base_url() . 'assets/Admin/images/logo.jpg'; ?>" alt="Logo actual" style="width:56px;height:56px;object-fit:cover;border-radius:50%;border:2px solid #009688;margin-right:12px;background:#fff;">
                                <div class="flex-grow-1">
                                    <input type="file" name="logo" id="logo" class="form-control-file" accept="image/png,image/jpeg,image/webp,image/gif" onchange="if(this.files && this.files[0]){ var r=new FileReader(); r.onload=function(e){ document.getElementById('previewLogo').src=e.target.result; }; r.readAsDataURL(this.files[0]); }">
                                    <small class="form-text text-muted">PNG, JPG o WEBP (máx. 2 MB). Se mostrará en el menú lateral.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <button type='button' class='btn btn-primary' onclick="actualizarEmpresa(event)">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</main>

