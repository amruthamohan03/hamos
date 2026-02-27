    <!--Delete Model-->    
            <div class='col-md-4 modal-grids'>       
                <div class='modal fade' id='exampleModal' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel'>
                    <div class='modal-dialog' role='document'>
                        <div class='modal-content'>
                            <div class='modal-header alert-info'> Warning </div>
                            <div class='modal-body'>
                                <p>You are trying to delete a data which already exists.Do you want to continue?</p>
                            </div>
                            <div class='modal-footer'>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <!--Delete Model-->
    </section>

<!-- Vendor -->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.autocomplete.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/bootstrap/js/bootstrap.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/nanoscroller/nanoscroller.js"></script>

<script src="<?php echo base_url(); ?>assets/vendor/magnific-popup/magnific-popup.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/select2/select2.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="<?php echo base_url(); ?>assets/javascripts/theme.js"></script>

<!-- Theme Custom -->
<script src="<?php echo base_url(); ?>assets/javascripts/theme.custom.js"></script>

<!-- Theme Initialization Files -->
<script src="<?php echo base_url(); ?>assets/javascripts/theme.init.js"></script>

<script>
    var $loading = $('#loading').hide();
    $(document)
            .ajaxStart(function () {
                $loading.show();
            })
            .ajaxStop(function () {
                $loading.hide();
            });

    $(function () {
        
        $(".notification").fadeOut(6000);
		
		var glow = $('.notification');
		setInterval(function(){
			glow.hasClass('glow') ? glow.removeClass('glow') : glow.addClass('glow');
		}, 700);
        
        $("#search").autocomplete({
            url         : '<?php echo base_url(); ?>index.php/DynamicData/getSearchLink?output=json',
            showResult  : function (data, value) {
                            return '<span style="z-index: 2000;">' + data + '</span>';
                        },
            onItemSelect: function (item) {
                            window.location.href = '<?php echo base_url(); ?>index.php/'+item.data;
                        },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });
        
        $(".datepicker2").datepicker({dateFormat: 'yy-mm-dd', changeMonth: true, changeYear: true});
    });

    $(document).ready(function () {
        $('#datatable-editable').DataTable();        
    });
    
    $(document).on('keyup keypress', 'form input[type="text"]', function(e) {
        if(e.which == 13) {
          e.preventDefault();
          return false;
        }
      });
      

</script>

</body>
</html>
