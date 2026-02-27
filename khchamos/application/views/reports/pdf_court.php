<!-- main content start-->
<style>
    table, th, td ,tr{
    border: 1px solid black ;
    border-collapse: collapse;    
    }    
    td{
        text-align:center;
    }
    body table {font-size: 12px !important;}
</style>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;">COURT REPORT</h3> 
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th>District</th>
                    <th>Complex</th>
                    <th>Court</th>
                    <th>Court Code</th>
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                    
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $result->district_name; ?></td>
                            <td><?php echo $result->complex_name; ?></td>
                            <td style="text-align:left;"><?php echo $result->court_name; ?></td>
                            <td><?php echo $result->court_code; ?></td>
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    }else{
                    echo '<tr><td colspan="4" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>