
<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
Class deliveryChallan extends BaseController
{
    public function index()
    {
   
    $query = $this->db->query("
    SELECT 
        delivery_challan.*, 
        tbl_client.name AS client_name,
        IFNULL(machine.id, 'N/A') AS machine_id,
        machines_type.name AS machines_type_name
    FROM 
        delivery_challan 
    INNER JOIN 
        tbl_client ON delivery_challan.client = tbl_client.id
    LEFT JOIN 
        machine ON delivery_challan.delivery_machine = machine.id
    LEFT JOIN 
        machines_type ON COALESCE(machine.machines_type_id, delivery_challan.others) = machines_type.id
    ORDER BY 
        delivery_challan.id DESC
");
  //  $this->output->enable_profiler(true);
    $data['delivery_chalans'] = $query->result();
        
        $this->global['pageTitle']  = 'Web Application: Operator Salary'; 
        $this->loadViews("deliveryChalan", $this->global, $data, NULL);
       // $this->output->enable_profiler(TRUE);
    }

    public function destroy()
    {
        $id =  $this->uri->segment(3);
        $this->dmodel->_delete('delivery_challan',['id'=> $id]);
         msgnpath('Delivery Challan has been deleted successfully!',base_url('DeliveryChallan'));
    }


    public function addDeliveryChalan()
    {
        $this->global['pageTitle']  = 'Add New Chalan'; 
        $data['clientlistss'] = $this->dmodel->_get_all("tbl_client",'ASC','name');
        $data['machines'] = $this->dmodel->_get_all("machine");
       
        $this->loadViews("addDeliveryChalan", $this->global,$data, NULL);
    }

    public function storeDeliveryChalan()
    {
        // Get the individual values from the input
        $client = $this->input->post('client');
        $delivery_date = $this->input->post('delivery_date');
        $delivery_from = $this->input->post('delivery_from');
        $delivery_place = $this->input->post('delivery_place');
        $billing_address = $this->input->post('billing_address');
        $delivery_address = $this->input->post('delivery_address');
        $notes = $this->input->post('notes');
        $truck_other_detail = $this->input->post('truck_other_detail');
        
        $published = $this->input->post('published');
        $delivery_machines = $this->input->post('delivery_machine');
        $others = $this->input->post('others');
        $quantities = $this->input->post('quantity');
        $other_quantity = $this->input->post('other_quantity');
        
        $value_of_goods = $this->input->post('value_of_goods');
        $co_address     = $this->input->post('co_address', FALSE);
		$co_name         = $this->input->post('co_name');
        $gst_no         = $this->input->post('gst_no');
		$hsn_code         = $this->input->post('hsn_code');
		$pan_no         = $this->input->post('pan_no');
    
        // Insert delivery challan data into delivery_challan table
        $challan_data = array(
            'client' => $client,
            'delivery_date' => $delivery_date,
            'delivery_from' => $delivery_from,
            'delivery_place' => $delivery_place,
            'billing_address' => $billing_address,
            'delivery_address' => $delivery_address,
            'value_of_goods' => $value_of_goods,
            'notes' => $notes,
            'truck_other_detail' => $truck_other_detail,
            'published' => $published,
            'co_address' => $co_address,
            'gst_no' => $gst_no,
			'hsn_code' => $hsn_code,
			'co_name' => $co_name,
			'pan_no' => $pan_no,
        );
        $this->db->insert("delivery_challan", $challan_data);
        
        // Get the last inserted ID
        $challan_id = $this->db->insert_id();
    
       
        foreach ($delivery_machines as $key => $delivery_machine) {
          
            $data = array(
                'challan_id' => $challan_id,
                'delivery_machine' => $delivery_machine,
                'quantity' => $quantities[$key],
              
            );
            // Insert each machine and quantity into the delivery_challan_details table
            $this->db->insert("delivery_challan_details", $data);
        }

        foreach ($others as $key => $other) {
            
            $data = array(
                'challan_id' => $challan_id,
                'others' => $other,
                'other_quantity' => $other_quantity[$key],
               
            );
           
            $this->db->insert("delivery_challan_others", $data);
        }


    
        // Redirect or show a success message
        msgnpath("Delivery Challan has been created successfully!", base_url('deliveryChallan'));
    }
    
    

    public function editDeliveryChalan($id)
    {
       $id = $this->uri->segment(3);
      
       $data['challandata'] = $this->dmodel->_find("delivery_challan",['id'=>$id]);
       $data['clientlistss'] = $this->dmodel->_get_all("tbl_client");
       $data['machines'] = $this->dmodel->_get_all("machine");
       $vals = $this->dmodel->_find("delivery_challan",['id'=>$id]);
        $query = "
        SELECT 
        delivery_challan_details.id AS details_id, 
        delivery_challan_details.*, 
        machine.*, 
        machines_type.*,
        (SELECT SUM(quantity) FROM delivery_challan_details WHERE challan_id = $id) AS total_quantity
    FROM 
        delivery_challan_details 
    LEFT JOIN 
        machine ON delivery_challan_details.delivery_machine = machine.id
    LEFT JOIN 
        machines_type ON COALESCE(machine.machines_type_id) = machines_type.id
    WHERE 
        delivery_challan_details.challan_id = $id
   ";
   
   $data['chalan_details_machines'] = $this->db->query($query)->result();
//    print_r($chalan_details_machines);
// die;
       $data['chalan_details_others'] = $this->dmodel->_find_where('delivery_challan_others',['challan_id'=> $id]); 
       
        //$data['chalan_details_machine']
        $data['selected'] = $this->dmodel->_find('machine',['id'=> $vals->delivery_machine]);
       
        $this->loadViews("editDeliveryChalan", $this->global,$data, NULL);
    }





    public function updateDeliveryChalan()
    {
        // Retrieve input data
        $input = $this->input->post();
        
        // Update delivery challan data
        $challan_data = array(
            'client' => $input['client'],
            'delivery_date' => $input['delivery_date'],
            'delivery_from' => $input['delivery_from'],
            'delivery_place' => $input['delivery_place'],
            'billing_address' => $input['billing_address'],
            'delivery_address' => $input['delivery_address'],
            'value_of_goods' => $input['value_of_goods'],
            'notes' => $input['notes'],
            'truck_other_detail' => $input['truck_other_detail'],
            'published' => $input['published'],
            'co_address' => $input['co_address'],
            'gst_no' => $input['gst_no'],
			'co_name' => $input['co_name'],
			'hsn_code' => $input['hsn_code'],
			'pan_no' => $input['pan_no'],
        );
        $this->dmodel->_update("delivery_challan", ['id' => $input['id']], $challan_data);
        
        // Update or insert delivery machines details
        if (!empty($input['delivery_machine'])) {
            foreach ($input['delivery_machine'] as $key => $delivery_machine) {
                $data = array(
                    'delivery_machine' => $delivery_machine,
                    'quantity' => $input['quantity'][$key],
                );
                $details_id = isset($input['details_id'][$key]) ? $input['details_id'][$key] : null;
    
                if ($details_id) {
                    // Update the existing record
                    $this->dmodel->_update("delivery_challan_details", ['id' => $details_id], $data);
                } else {
                    // Insert a new record
                    $data['challan_id'] = $input['id'];
                    $this->db->insert("delivery_challan_details", $data);
                }
            }
        }
    
        // Update or insert other details
        if (!empty($input['others'])) {
            foreach ($input['others'] as $key => $other) {
                $data = array(
                    'others' => $other,
                    'other_quantity' => $input['other_quantity'][$key],
                );
                $other_details_id = isset($input['other_details_id'][$key]) ? $input['other_details_id'][$key] : null;
    
                if ($other_details_id) {
                    // Update the existing record
                    $this->dmodel->_update("delivery_challan_others", ['id' => $other_details_id], $data);
                } else {
                    // Insert a new record
                    $data['challan_id'] = $input['id'];
                    $this->db->insert("delivery_challan_others", $data);
                }
            }
        }
        
        msgnpath('Delivery Challan has been Updated!', base_url('deliveryChallan'));
    }
    

    


    public function delete_row_machine(){
        $id = $this->uri->segment(3);
       $this->dmodel->_delete('delivery_challan_details',['id'=> $id]);
       msgnback('Row has deleted!');
    }
    

    public function delete_row_other(){
        $id = $this->uri->segment(3);
       $this->dmodel->_delete('delivery_challan_others',['id'=> $id]);
       msgnback('Row has deleted!');
    }

    public function vendorAdd()
    {
        $data = $this->input->post();
        $this->dmodel->_insert('tbl_client',$data);
       
       msgnpath('vendor has added!',base_url('DeliveryChallan/addDeliveryChalan'));
    }

    public function get_client_details(){
        $id =  $this->input->post('client');
        $data = $this->dmodel->_find('tbl_client',['id'=> $id]);
        echo json_encode($data);
    }

    public function get_other_items()
    {
        // $item = $this->input->post('item');
        // $other = $this->input->post('other');
        $clientlistss = $this->dmodel->_get_all("tbl_client",'ASC','name');
        $machines = $this->dmodel->_get_all("machine");

            echo '<select class="form-control select2" id="delivery_machine" name="delivery_machine" style="min-width: 185px;" required >
                <option value="">Select machine</option>';
            if (!empty($machines)) {
                foreach ($machines as $machine) {
                    ?>  	
                    <option value="<?php echo $machine->id; ?>" <?php if (isset($machine->id)) { if ($client->id === $machine->id) { echo "selected='selected'"; } } ?>><?php echo $machine->machine_model . " [" . $machine->machine_sr_no . "]"; ?></option>';
                    <?php
                }
            }
            echo '</select>';
       
    }
   

    public function download()
    {
        $id =  $this->uri->segment(3);
        $delivery_data = $this->dmodel->_find('delivery_challan',['id'=> $id]);
        // $get_all =  $this->dmodel->_finds('delivery_challan_details',['challan_id'=> $id]);
      
         $machine = $this->dmodel->_find('machine',['id'=> $delivery_data->delivery_machine]);
         $machine_type = $this->dmodel->_find('machines_type',['id'=> $machine->machines_type_id]);
      //  print_r($machine_type->name);

       // $this->dmodel->_returnLabel('machines_type',['id'=> $machine->machines_type_id],'name');
       $query = "
       SELECT 
        delivery_challan_details.*, 
        machine.*, 
        machines_type.*,
        (SELECT SUM(quantity) FROM delivery_challan_details WHERE challan_id = $id) AS total_quantity
    FROM 
        delivery_challan_details 
    LEFT JOIN 
        machine ON delivery_challan_details.delivery_machine = machine.id
    LEFT JOIN 
        machines_type ON COALESCE(machine.machines_type_id) = machines_type.id
    WHERE 
        delivery_challan_details.challan_id = $id
   ";
   
   $get_all = $this->db->query($query)->result();

   $sql = "SELECT delivery_challan_others.*
   FROM delivery_challan_others
   JOIN delivery_challan ON delivery_challan_others.challan_id = delivery_challan.id
   WHERE delivery_challan.id = $id";
   $get_others = $this->db->query($sql)->result();
   //print_r($get_others);
   //die;
       
        $client = $this->dmodel->_find('tbl_client',['id'=> $delivery_data->client]);
       //PDF Generating Process starting.

            ob_start();
        
            $this->load->library('Mypdf');

            $pdf = new TCPDF();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            $pdf->SetFont('helvetica', '', 10);
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Your Name');
            $pdf->SetTitle('Delivery Challan');
            $pdf->SetSubject('Your Subject');
            $pdf->SetKeywords('Keywords');

            $pdf->AddPage();

            $html = '<!DOCTYPE  html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
            <html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
               <head>
                  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
                  <title>DELIVERY CHALLAN </title>
                  <style type="text/css"> * {margin:0; padding:0; text-indent:0; }
                     .s1 { color: black; font-family:Calibri, sans-serif; font-style: normal; font-weight: normal; text-decoration: none;  }
                     .s2 { color: #5B9AD4; font-family:Calibri, sans-serif; font-style: normal; font-weight: bold; text-decoration: underline; }
                     .s3 { color: black; font-family:Calibri, sans-serif; font-style: normal; font-weight: bold; text-decoration: none; }
                     table, tbody {vertical-align: top; overflow: visible; }
                  </style>
               </head>
               <body>
                  <p style="text-indent: 0pt;text-align: left;"><br/></p><table style="border-collapse: collapse; margin-left: 6.26998pt;" cellspacing="0">
            <tbody>
            <tr style="height: 20pt;">
            <td style="width: 120pt;border-left-style: solid;border-left-width:1pt; border-top-style: solid; border-top-width:1pt;" colspan="3">
            <div class="s1" style="float:left;" ></div>
            </td>
            <td style="width: 405pt; border-top-style: solid; border-top-width:1pt;   border-right-style: solid; border-right-width:1pt;" >
            
            <div class="s1" style="text-align:center;">
            <div>'.$delivery_data->co_name.'<br>'.$delivery_data->co_address.'</div>
            <br>
            
            
            </div>
            </td>
            </tr>
            <tr style="height: 1pt;">
            <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 299pt; border-width:1pt; border:1px solid #000;">
            <div class="s1" style="padding-left: 77pt; text-indent: 0pt; line-height: 12pt; text-align: center;"><b>Challan No. : RPL/DC/23-24/'.$delivery_data->id.'</b></div>
            </td>
            </tr>
            <tr style="height: 14pt;">
            <td style="width: 525pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="3">
            <div class="s3" style="padding-left: 130pt; padding-right: 127pt; text-indent: 0pt; line-height: 12pt; text-align: center;">DELIVERY CHALLAN</div>
            </td>
            </tr>
            <tr style="height: 14pt;">
            <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-bottom-style: solid; border-bottom-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 299pt; border-width:1pt; border:1px solid #000;">
            <div class="s1" style="padding-left: 14pt; text-indent: 0pt; line-height: 12pt; text-align: left;">DATE: '.$delivery_data->delivery_date.'</div>
            </td>
            </tr>
			
            <tr style="height: 16pt;">
            <td style="width: 226pt; border-top-style: solid; border-top-width:1pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; text-align: left;"><b>TO</b></div>
            </td>
            <td style="width: 299pt; border-top-style: solid; border-top-width:1pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; text-align: left;"><b>FROM :-</b></div>
            </td>
            </tr>
            <tr style="height: 15pt;">
            <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 13pt; text-align: left;letter-spacing:0.24px;">'.$client->name."<br>".$delivery_data->billing_address.'</div>
            </td>
            <td style="width: 299pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 13pt; text-align: left;text-transform:uppercase;letter-spacing:0.24px;">'.$delivery_data->delivery_from.'</div>
            </td>
            </tr>
			
			<tr>
    <td style="width: 226pt; border-top-style: solid; border-top-width:1pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
    </td>
    <td style="width: 299pt; border:1px solid #000; vertical-align: top;">
        <div class="s1" style="text-indent: 0pt; text-align: left; vertical-align: text-top; margin-bottom: -10pt;"><b>DELIVERY ADDRESS</b><br></div>
    </td>
</tr>
<tr style="height: 5pt;">
    <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
    </td>
    <td style="width: 299pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;">
        <div class="s1" style="padding-left: 1pt; text-indent: 0pt; line-height: 13pt; text-align: left; text-transform: uppercase; letter-spacing: 0.24px;">'.$delivery_data->delivery_address.'</div>
    </td>
</tr>
			
			
            <tr style="height: 15pt;">
            <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div class="s1" style="padding-left: 5pt; text-indent: 0pt; line-height: 13pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 299pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 13pt; text-align: left;">&nbsp;</div>
            </td>
            </tr>
            <tr style="height: 15pt;">
            <td style="width: 226pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;" colspan="2">
            <div class="s1" style="padding-left: 5pt; text-indent: 0pt; line-height: 13pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 299pt; border-left-style: solid; border-left-width:1pt; border-right-style: solid; border-right-width:1pt;">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 13pt; text-align: left;">&nbsp;</div>
            </td>
            </tr>
            
            
            
            
            <tr style="height: 14pt;">
            <td style="width: 41pt; border-width:1pt;border:1px solid #000;">
            <div class="s1" style="text-indent: 0pt; text-align: center;font-weight:bold;">S.NO</div>
            </td>
            <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
            <div class="s1" style="text-indent: 0pt; text-align: center;font-weight:bold;">DESCRIPTION OF GOODS</div>
            </td>
            <td style="width: 258pt; border-width:1pt;border:1px solid #000;">
            <div  class="s1" style="text-indent: 0pt; text-align: center;font-weight:bold;">QTY</div>
            </td>
            </tr>
            ';
            
            // foreach ($get_all as $gets) {
                
            //     $html .= '<tr style="height: 14pt;">
            //                 <td style="width: 41pt; border-width:1pt; border:1px solid #000;">
            //                     <div class="s1" style="padding-right: 15pt; text-indent: 0pt; line-height: 12pt; text-align: right;">1</div>
            //                 </td>
            //                 <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
            //                     <div class="s1" style="padding-left: 64pt; text-indent: 0pt; line-height: 12pt; text-align: left;">';
            //     $html .=  strtoupper($gets->name)." ".$gets->machine_model;
            //     $html .= '</div>
            //                 </td>
            //                 <td style="width: 258pt; border-width:1pt;border:1px solid #000;">
            //                     <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: center;"> '.$gets->quantity.'</div>
            //                 </td>
            //             </tr>';
            // }

            // foreach ($get_others as $get_other) {
                
            //     $html .= '<tr style="height: 14pt;">
            //                 <td style="width: 41pt; border-width:1pt; border:1px solid #000;">
            //                     <div class="s1" style="padding-right: 15pt; text-indent: 0pt; line-height: 12pt; text-align: right;">1</div>
            //                 </td>
            //                 <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
            //                     <div class="s1" style="padding-left: 64pt; text-indent: 0pt; line-height: 12pt; text-align: left;">';
            //     $html .= $get_other->others;
            //     $html .= '</div>
            //                 </td>
            //                 <td style="width: 258pt; border-width:1pt;border:1px solid #000;">
            //                     <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: center;"> '.$get_other->other_quantity.'</div>
            //                 </td>
            //             </tr>';
            // }

            
            $merged_data = array_merge($get_all, $get_others);
                $sum = 0;
                $i = 1;
            foreach ($merged_data as $data) {
                $html .= '<tr style="height: 14pt;">
                            <td style="width: 41pt; border-width:1pt; border:1px solid #000;">
                                <div class="s1" style="padding-right: 15pt; text-indent: 0pt; line-height: 12pt; text-align: center;">'.$i++.'</div>
                            </td>
                            <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
                                <div class="s1" style="padding-left: 64pt; text-indent: 0pt; line-height: 12pt; text-align: center;">';
            
                if (isset($data->name) && isset($data->machine_model)) {
                    $html .= strtoupper($data->name)." ".$data->machine_model." [". $data->machine_sr_no ."]";
                } elseif (isset($data->others)) {
                    $html .= $data->others;
                }
            
                $html .= '</div>
                            </td>
                            <td style="width: 258pt; border-width:1pt;border:1px solid #000;">
                                <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: center;"> ';
                                if (isset($data->quantity)) {
                                    $html .= $data->quantity;
                                    $sum += $data->quantity; // Update sum with quantity
                                } elseif (isset($data->other_quantity)) {
                                    $html .= $data->other_quantity;
                                    $sum += $data->other_quantity; // Update sum with other_quantity
                                }
            
                $html .= '</div>
                            </td>
                        </tr>';
            }
            $html .= '<tr style="height: 14pt;">
            <td style="width: 41pt; border-width: 1pt;border:1px solid #000;">
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
            <div class="s1" style="padding-left: 101pt; padding-right: 98pt; text-indent: 0pt; line-height: 12pt; text-align: center;">HSN CODE - '.$delivery_data->hsn_code.' </div>
            </td>
            <td style="width: 258pt; border-width: 1pt;border:1px solid #000;">
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
            </td>
            </tr>';
            $html .= '<tr style="height: 14pt;">
            <td style="width: 41pt; border-width: 1pt;border:1px solid #000;">
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
            </td>
            <td style="width: 226pt; border-width:1pt;border:1px solid #000;">
            <div class="s1" style="padding-left: 101pt; padding-right: 98pt; text-indent: 0pt; line-height: 12pt; text-align: center;">Total</div>
            </td>
            <td style="width: 258pt; border-width: 1pt;border:1px solid #000;">
            <div class="s1" style="padding-left: 3pt; text-indent: 0pt; line-height: 12pt; text-align: center;">'.($sum).'</div>
            </td>
            </tr>
            <tr style="height: 14pt;">
            <td style="width: 525pt; border-width:1pt;border:1px solid #000;" colspan="3">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: left;">VALUE OF GOODS APPROX : RS. '.$delivery_data->value_of_goods.'</div>
            </td>
            </tr>
            <tr style="">
            <td style="width: 525pt; border-width:1pt;border:1px solid #000;" colspan="3">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: left;">NOTE: <strong>'.$delivery_data->notes.'</strong></div>
            </td>
            </tr>
            <tr style="">
            <td style="width: 525pt; border-width:1pt;border:1px solid #000;" colspan="3">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: left;">REMARK: <strong>'.$delivery_data->truck_other_detail.'</strong></div>
            </td>
            </tr>
            <tr style="">
            <td style="width: 525pt; border-width:1pt;border:1px solid #000;" colspan="3">
            <div class="s1" style="text-indent: 0pt; text-align: right;">For '.$delivery_data->co_name.'</div>
            <table style="float: right;" border="0" cellspacing="0" cellpadding="2">
            <tbody>
            <tr>
            <td><p style="text-align:right;"> <img src="'.base_url('uploads/sign/sig.jpg').'" alt="" width="182" height="58" /></p>  </td>
            </tr>
            </tbody>
            </table>
            <div style="text-indent: 0pt; text-align: left;">&nbsp;</div>
           
            <div class="s1" style="text-indent: 0pt; line-height: 12pt; text-align: right;">Authorised Signatory</div><br>
            </td>
            </tr>
            
            <tr style="height: 14pt;">
            <td style="width: 226pt; border-top-style: solid; border-top-width:1pt; border-left-style: solid; border-left-width:1pt; border-bottom-style: solid; border-bottom-width:1pt;" colspan="2">
            <div class="s1" style="padding-left:1pt; text-indent: 0pt; line-height: 12pt; text-align: left;">GSTIN:- '.$delivery_data->gst_no.'</div>
            </td>
            <td style="width:41pt;border-top-style:solid;border-top-width:1pt;border-bottom-style:solid;border-bottom-width:1pt"><p style="text-indent: 0pt;text-align: left;"><br/></p></td>
            <td style="width: 258pt; border-top-style: solid; border-top-width:1pt; border-bottom-style: solid; border-bottom-width:1pt; border-right-style: solid; border-right-width:1pt;">
            <div class="s1" style="padding-left: 144pt; text-indent: 0pt; line-height: 12pt; text-align: right;">PAN No.: '.$delivery_data->pan_no.'</div><br>
            </td>
            </tr>
            </tbody>
            </table>';
            


// Write HTML content to PDF


$pdf->writeHTML($html, true, false, true, false, '');

// Close PDF
// $pdf->Output('RPL/DC/23-24-'.$delivery_data->id.'.pdf', 'D');
$pdf->Output('RPL/DC/23-24-'.$delivery_data->id.'.pdf', 'D');
// Output buffering end karein
ob_end_flush();

    }

    public function __construct(){
        parent::__construct();
        $this->load->model('user_model');
        $this->isLoggedIn();   
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');
        $this->load->model('Dynamic_model','dmodel');
    }
}