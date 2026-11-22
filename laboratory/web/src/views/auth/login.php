<?php include_once __DIR__ .'/../template/document-start.php';?>

    <p>Usuario: <strong>admin</strong>  Clave: <strong>1234</strong></p>
    <p>Usuario: <strong>user</strong>  Clave: <strong>1234</strong></p>


        <!--pattern: text El nombre debe de contener entre 4 y 15 letras o números sin espacios: pattern="[a-zA-Z0-9\d_]{0,50}" -->	
    <!-- email: [a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*@[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{1,5} -->
    <div class="row col-md-4 offset-md-4 text-center" style="margin-top: 2%; background-color: #d9dbdb; border-radius: 10px; padding: 20px;">
        <form name="loginform"  class='form-horizontal' id="loginform" action="index" method="post">
            <div class="form-group m-4">
                <h5>Login</h5>
                <label for="error" class="control-label text-danger"><?php if(isset($this->param)) echo $this->param;?></label>
            </div> 
            <!--m4= es margin 4-->
            <div class='form-group m-4'>
                <label for="user_name" class='control-label'>Name</label>
                <input type="text" class="form-control" name="user_name" id="user_name" title='Se necesita un nombre' placeholder="Nombre:" required />
            </div>
            <div class='form-group m-4'>
                <label for="password"  class='control-label'>Password</label>
                <input type="password" class="form-control" name="password" id="password"  title='Se necesita una clave' placeholder="Contrase&ntilde;a:" required />
            </div>
            <div class='form-group m-4' > 
                <input type="submit" name="submit" class="btn btn-primary btn-sm" value="login" />
                <br><a href="<?php echo PATHSERVER;?>Auth/recoveryPassword" class="btn btn-link fs-6 fw-lighter text-decoration-none" title="Recover your password">Have you lost your password??</a>
            </div> 
        </form>
    </div>

<?php include_once __DIR__ .'/../template/document-end.php';?>s