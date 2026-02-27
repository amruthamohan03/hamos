<!-- main content start-->
<style>
    table, th, td ,tr{
    border: 1px solid black ;
    border-collapse: collapse;    
    }    
    td{
        text-align:center;
    }
/*    body {font-family:Courier !important;}*/

    body table {font-size: 12px !important;}
</style>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;"><?php echo $main_heading;?></h3> 
    <div>
        <table border="0" width="100%">
            <tr>
        <?php
                $districtName    = array(); 
                foreach ($district_names as $dist) {
                    $districtName[$dist->id]  = $dist->district_name;
                }
            if($district_id!= 0){
                ?> 
                 <td colspan="2" width="50%">District :<?php echo " ".$districtName[$district_id];?></td>
            <?php }
           
            
            if($build_type_id != 0){
                if($build_type_id == 1){
                    $build_type  = 'Judicial';
                } else if($build_type_id == 2){
                    $build_type  = 'Government';
                } else if($build_type_id == 3){
                    $build_type  = 'Rented';
                }
                ?>
                  <td colspan="2" width="50%">Building type :<?php echo " ".$build_type;?></td>
           <?php }
            
        ?>
        
                
               
            </tr>
        </table>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <?php if($district_id== 0){ ?>
                    <th>District</th>
                    <?php } ?>
                    <th>Complex</th>
                    <?php if($build_type_id== 0){ ?>
                    <th>Building Type</th>
                    <?php } ?>
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                    
                if(isset($records) && count($records)>0){
                    $build_type      = '';                    
                    foreach ($records as $result) { 
                        if($result->build_type_id == 1){
                            $build_type  = 'Judicial';
                        } else if($result->build_type_id == 2){
                            $build_type  = 'Government';
                        } else if($result->build_type_id == 3){
                            $build_type  = 'Rented';
                        }
                        
                    ?>  
                    
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <?php if($district_id == 0){ ?>
                            <td><?php echo $result->district_name; ?></td>
                            <?php } ?>                            
                            <td style="text-align:left;"><?php echo $result->complex_name; ?></td>
                            <?php if($build_type_id== 0){ ?>
                            <td style="text-align:left;"><?php echo $build_type; ?></td>
                            <?php } ?>
                        </tr>
                         <?php                     
                    }  
                    
                } else {
                    echo '<tr><td colspan="4" align="center">No record !</td></tr>';
                } ?>
            </tbody>
        </table>
    </div>
</div>