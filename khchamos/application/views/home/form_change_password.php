<section role="main" class="content-body">
    <header class="page-header">
        <h2><?php echo $main_heading; ?></h2>

        <div class="right-wrapper pull-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="<?php echo base_url(); ?>index.php/home">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span><?php echo $breadcrumbs1; ?></span></li>
                <li><span><?php echo $breadcrumbs2; ?></span></li>
            </ol>

            <a class="sidebar-right-toggle"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>

    <!-- start: page -->


    <div class="row">
        <div class="col-md-12">
            <section class="panel">
                <header class="panel-heading">
                    <div class="panel-actions">
                        <a href="#" class="fa fa-caret-down"></a>
                        <!--                                        <a href="#" class="fa fa-times"></a>-->
                    </div>

                    <h2 class="panel-title"><?php echo $form_heading; ?></h2>

                    <p class="panel-subtitle">
                        <?php echo $form_sub_heading; ?>
                    </p>
					<?php $flashdata = $this->session->flashdata('message'); if(isset($flashdata)) { ?>
                    <div class="notification" style="text-align: center; padding: 10px; background-color: #dde9f1; color: #023060;">
                        <b><?php echo $this->session->flashdata('message'); ?></b>
                    </div>
					<?php } ?>
                </header>
                <form id="data_form" name="data_form">
                    <input type="hidden" id="db_pass" name="db_pass" value="<?php echo $password[0]->password;?>"/>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-10">
                                <div class="form-group">
                                    <label class="col-md-3 control-label" for="oldPassword">Old Password</label>
                                    <div class="col-md-6">
                                        <input type="password" class="form-control" id="oldPassword" name="oldPassword">
                                    </div>
                                </div> 
                            </div>
                        </div>
                        <br/>
                        <div class="row">
                            <div class="col-sm-10">
                                <div class="form-group">
                                    <label class="col-md-3 control-label" for="newPassword">New Password</label>
                                    <div class="col-md-6">
                                        <input type="password" class="form-control" id="newPassword" name="newPassword">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br/>
                        <div class="row">
                            <div class="col-sm-10">
                                <div class="form-group">
                                    <label class="col-md-3 control-label" for="passwordRepeat">Repeat New Password</label>
                                    <div class="col-md-6">
                                        <input type="password" class="form-control" id="passwordRepeat" name="passwordRepeat">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <footer class="panel-footer">
                        <button type="submit" class="btn btn-primary" id="submit">SAVE</button>
                        <?php if($this->session->userdata('user_type_id')== 3 || $this->session->userdata('user_type_id')== 4) { ?>
                        <button class="btn btn-success" id="reset" type="button" onclick="window.location.href = '<?php echo base_url(); ?>index.php/home/court';">COURT SETTINGS</button>
                        <?php } ?>
                        <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                    </footer>
                </form>
            </section>
        </div>
    </div>
</section>
</div>
<script>
    // -----------------Form Submit Starts------------------ //
    $(function () {
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                newPassword: {
                    required    : true,
                    minlength   : 5
                },
                passwordRepeat: {
                    minlength   : 5,
                    equalTo     : "#newPassword"
                },
                oldPassword :{
                    required: true,
                    equalTo : "#db_pass"
                }
                
            },
            messages: {
                oldPassword: "Please Enter Old Password",
                newPassword: "Please Enter New Password",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var newPassword = $("#newPassword").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/Profile/crudData",
                    data    : {newPassword: newPassword},
                    success : function (data) {
                        window.location.href = '<?php echo base_url(); ?>index.php/home/profile';
                    }
                });
                return false;
            }
        });
    });
</script>
