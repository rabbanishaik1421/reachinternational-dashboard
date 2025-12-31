<?php


function create_pdf($data,$date) {
//echo "=======>>>>>>>> <[pre>".$order_id; print_r($data); exit;
    $CI = & get_instance();
    ob_start();
    ob_end_clean();

    $CI->load->library('Mypdf');
//define(PDF_MARGIN_TOP , '2');


    $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
// fix heder height
    $pdf->SetTopMargin(6);

//fix footer height
    $pdf->SetAutoPageBreak(TRUE, 8);

// set font size
    $pdf->SetFontSize('10');

    $pdf->SetPrintHeader(false);
    $pdf->AddPage();
    $pdf->WriteHTML($data['html']);

    $pdfFilePath = FCPATH . "invoice/Invoice.pdf";
//echo "In view pdf  view  ".FCPATH.'assets/pdf/'.$po_number.'.pdf';exit;
    ob_end_clean();
//$pdf->Output($pdfFilePath, 'I'); 
//echo "=======>>>>>>>> <pre>".$order_id; print_r($data); exit;
    $pdf->Output($date.'.pdf', 'D');

//ob_end_flush();
}


function form_auto_fields($table = null, $db_record = null, $exceptions = array(), $vocab = array(), $col1,$front,$redirect)
{
    // table name required
    if(!is_null($front))
    {
    $front='style="font-weight: bolder; color: black;text-align: left;margin-left: 10px;font-size: 10pt; float:left;width:30%;"';
	}
if(!is_null($table))
    {
        // get CI super object
        $ci =& get_instance();

        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field)
        {
           
           $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        
        // default EXCEPTIONS
        // is merged with passed $exceptions array
        $default_exceptions = array(
               'updatedDtm',
            'updatedBy',
            'createdDtm',
            'isDeleted',
            'gst_tax_identification_number',
            'gst_tax_issuing_country',
            'fiscal_year',
            'xfiscal_year',
            'org_id',
            'xorg_id',
            'xcreate_date_time',
            'xchange_date_time',
            'xcreate_user',
            'xchange_user',
            'xstation_id',
            'createdBy'
        );
        $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions;
        
        // default VOCAB list
        // is merged with passed $vocab array
   $default_vocab = array();
       /*           'email' => 'Email',
            'pass' => 'Password',
            'fname' => 'First Name',
            'lname' => 'Last Name',
            'addr' => 'Address',
            'city' => 'City',
            'st' => 'State',
            'zip' => 'Zip',
            'phone' => 'Phone',
            'about' => 'About'
        ); */
        $vocab = (!empty($vocab) AND is_array($vocab)) ? array_merge($vocab,$default_vocab) : $default_vocab;
        
        // db record
        if(!is_null($db_record))
        {
            $db_record = $db_record->row_array();
        }
        
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields = array();
        $form_multipart = false;
        $joined_tables = array();
            
        foreach($q->result() as $field)
        {
			// echo "<pre>"; print_r($field);echo "</pre>";
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            
            // get field's db record (if passed)
            $field_db_record = (isset($db_record[$col->name])) ? $db_record[$col->name] : '';


            // exclude EXCEPTIONS, primary keys, auto_incrementing fields, timestamps
        
			 if($col->primary == 0 AND $col->auto_increment == 0 AND $col->type != 'timestamp' AND !in_array($col->name,$exceptions))
              {
				// echo  $field_db_record ; echo "<br>";
                if($col->type == 'varchar')
                // VARCHAR
                {
                    $field_output .= '<input class="form-control " type="'.($col->name == 'pass' ? 'password' : 'text').'" name="'.$col->name.'" value="'.$field_db_record.'" class="" />';
                }
                elseif($col->type == 'text')
                // TEXT
                {
                    $field_output .= '<textarea  class="form-control " name="'.$col->name.'" class="">'.$field_db_record.'</textarea>';
                }
                elseif($col->type == 'int')
                // INTEGER
                {   
				    if($col->primary == 1 )
                // DECIMALS and FLOATS
                    {
                    $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'"class="numeric" />';
                     }
					 else {
                    $short_name = rtrim($col->name,'_id');
                    $join_table = false;
                    
                    // check if field has corresponding table
                    // example: cat_id will have table "cats" or "{$table}_cats"
                    if($ci->db->table_exists($short_name.'s'))
                    {
                        $join_table = $short_name.'s';
                    }
                    elseif($ci->db->table_exists($table.'_'.$short_name.'s'))
                    {
                        $join_table = $table.'_'.$short_name.'s';
                    }
                    elseif($ci->db->table_exists($table.'_'.$short_name))
                    {
                        $join_table = $table.'_'.$short_name;
                    }
                    
                    // if table found, create dropdown
                    if($join_table)
                    {
                        $joined_tables[] = $join_table; // this is used AFTER the loop to exlude this table when looking for lookup tables
                        
                        $q = $ci->db->get($join_table);
                        $field_output .= form_dropdown($col->name,$q,$field_db_record);
                    }
                    // otherwise, create input field
                    else
                    {
                        $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'" class="numeric" />';
                    }
                    }
                }
                elseif($col->type == 'tinyint' AND $col->length == 1)
                // TINYINT (bool)
                {
                    $field_output .= "<ul>\n";
                    $field_output .= '<li><input class="form-control " type="radio" name="'.$col->name.'" value="1" class="checkbox"'.($field_db_record === '1' ? ' checked="checked"' : '').' /><span>Yes</span></li>'."\n";
                    $field_output .= '<li><input class="form-control " type="radio" name="'.$col->name.'" value="0" class="checkbox"'.($field_db_record === '0' ? ' checked="checked"' : '').' /><span>No</span></li>'."\n";
                    $field_output .= "</ul>\n";
                }
                elseif($col->type == 'decimal' OR $col->type == 'float')
                // DECIMALS and FLOATS
                {
                    
                }
                elseif($col->type == 'date' OR $col->type == 'timestamp')
                // DATES and TIMESTAMPS
                {
                    $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'" class="date" />';
                }
                
                // after all that, if field has been created, build final <li> output
                if($field_output != '')
                {
                    $fields[$count] = '<div class="form-group '.$col1.'">';
                    $fields[$count] .= '<label class="text-left">';
                    if($short_name != '')
                    {
                        $fields[$count] .= ucwords($short_name);
                    }
                    elseif(isset($vocab[$col->name]))
                    {
                        $fields[$count] .= $vocab[$col->name ];
                    }
                    else
                    { $name317="";
						 if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                        $fields[$count] .= $name317;
                    }
                    $fields[$count] .= '</label>';
                    $fields[$count] .= '<div class="clearfix">'.$field_output.'</div>';
                    $fields[$count] .= '</div>';
                    
                    $count++;
                }
            }
			elseif($col->primary == 1 AND $col->auto_increment == 1 AND  $field_db_record!==''){
				     $field_output .= '<input class="form-control " type="hidden" name="ex[value]" value="'.$field_db_record.'" class="date" /><input class="form-control " type="hidden" name="ex[name]" value="'.$col->name.'" class="date" />';
					 if($field_output != '')
                {
                    $fields[$count] = '<div class="form-group '.$col1.'">';
                  
                    $fields[$count] .= '<div class="clearfix">'.$field_output.'</div>';
                    $fields[$count] .= '</div>';
                    
                    $count++;
                }
			}
			
        }
        
        // before we wrap this up, let's check for
        // lookup tables related to this form
        $tables = $ci->db->list_tables();
        foreach($tables as $t)
        {
            // related tables will include original table's name
            // but we obviously want to exclude the original table,
            // already joined tables and bridge tables
            if(strpos($t,$table) !== FALSE AND $t != $table AND !in_array($t, $joined_tables) AND strpos($t,'_bridge') === FALSE)
            {
                $lookup_field_output = "<ul>\n";
                $q = $ci->db->get($t);
                if($q->num_rows() > 0)
                {
                    $bridged = array();
                            
                    // if db record passed, check bridge table for relational data
                    if(isset($db_record['id']) AND $ci->db->table_exists($t."_bridge"))
                    {
                        // get bridged records
                        $bridge = $ci->db->where($table[0]."id",$db_record['id'])->get($t."_bridge");
                        if($bridge->num_rows() > 0)
                        {
                            $bridged = array();
                            foreach($bridge->result() as $b)
                            {
                                $bridged[] = $b->id;
                            }
                        }
                    }
                    
                    foreach($q->result() as $cb)
                    {
                        $checked = (in_array($cb->id,$bridged)) ? 'checked="checked" ' : '';
                        $lookup_field_output .= '<li><input type="checkbox" value="'.$cb->id.'" class="checkbox" '.$checked.'/><span>'.$cb->name.'</span></li>'."\n";
                    }
                    $lookup_field_output .= "</ul>\n";
                
                    $fields[$count] = "<li>\n";
                    $fields[$count] .= "<label>".ucwords(str_replace('_',' ',ltrim(ltrim($t,$table),'_')))."</label>\n";
                    $fields[$count] .= "<div>\n".$lookup_field_output."\n</div>\n";
                    $fields[$count] .= "</li>\n";
                
                    $count++;
                }
            }
        }
        
        // ok, we're done
        $output = '<div class="box-header">
                        <h3 class="box-title">FORM</h3>
                    </div>';
        $output .= '<div class="box-body box ">';
        $output .= implode("\n",$fields);
        $output .= "\n".'</div><div class="box-footer">
                            <input type="hidden" class="btn btn-primary" value="'.$table.'" name="table"><input type="submit" class="btn btn-primary" value="Submit">
                            <input type="reset" class="btn btn-default" value="Reset">
                        '."\n";
        $output .= '</div>';
        
        return $output;
        
    }

}

// Modified form_dropdown() helper function

function form_dropdown($name = '', $options = array(), $selected = array(), $extra = '')
{
    if ( ! is_array($selected))
    {
        $selected = array($selected);
    }

    if ($extra != '') $extra = ' '.$extra;

    $multiple = (count($selected) > 1 && strpos($extra, 'multiple') === FALSE) ? ' multiple="multiple"' : '';

    $form = '<select name="'.$name.'"'.$extra.$multiple.">\n";
    
    // check if $options is an object, if not, proceed with array
    if(!is_object($options))
    {
        // create first blank option
        $form .= '<option value=""></option>'."\n";
        
        foreach ($options as $key => $val)
        {
        
            $key = (string) $key;
        
            if (is_array($val))
            // optgroup (multidimensional array passed)
            {
                $form .= '<optgroup label="'.$key.'">'."\n";

                foreach ($val as $optgroup_key => $optgroup_val)
                {
                    $sel = (in_array($optgroup_key, $selected)) ? ' selected="selected"' : '';

                    $form .= '<option value="'.$optgroup_key.'"'.$sel.'>'.(string) $optgroup_val."</option>\n";
                }

                $form .= '</optgroup>'."\n";
            }
            // no optgroup
            else
            {
                $sel = (in_array($key, $selected)) ? ' selected="selected"' : '';

                $form .= '<option value="'.$key.'"'.$sel.'>'.(string) $val."</option>\n";
            }
        }
    }
    // $options is an object (likely a DB object)
    else
    {
        // create first blank option element
        $form .= '<option value=""></option>'."\n";
        
        foreach ($options->result_array() as $row)
        {
            /**
             * need to get first 2 values in row's associative array.
             * in order to do so we must first get the keys of the array,
             * and use them later to reference numeric positions.
             */
            $row_keys = array_keys($row);
            
            // check if the first value in the array (likely the row id) is in the $selected array
            $sel = (in_array($row[$row_keys[0]], $selected)) ? ' selected="selected"' : '';
            
            $option_value = $row[$row_keys[0]];
            $option_display = $row[$row_keys[1]];
            
            $form .= '<option value="'.$option_value.'"'.$sel.'>'.$option_display."</option>\n";
        }
    }

    $form .= '</select>';

    return $form;
}

// datatable formn searching 
function viewdata($table = null, $db_record317 = null, $exceptions = array(), $vocab = array())
{


    // table name required
    if(!is_null($table))
    {
        // get CI super object
        $ci =& get_instance();

        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field)
        {
           
           $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        
        // default EXCEPTIONS
        // is merged with passed $exceptions array
         $default_exceptions = array(
  /*           'updatedDtm',
            'updatedBy',
            'createdDtm',
            'isDeleted',
            'createdBy',
            'gst_tax_identification_number',
            'gst_tax_issuing_country', */
            'fiscal_year',
            'xfiscal_year',
            'org_id',
            'xorg_id',
            'xcreate_date_time',
            'xchange_date_time',
            'xcreate_user',
            'xchange_user',
            'xstation_id'
        );
        $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions;
        
        // default VOCAB list
        // is merged with passed $vocab array
   $default_vocab = array();
    
        $vocab = (!empty($vocab) AND is_array($vocab)) ? array_merge($vocab,$default_vocab) : $default_vocab;
        
        // db record
     
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields = array();
        $form_multipart = false;
        $joined_tables = array();
            
        foreach($q->result() as $field)
        {
			// echo "<pre>"; print_r($field);echo "</pre>";
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            
            // get field's db record (if passed)
            $field_db_record317 = (isset($db_record317[$col->name])) ? $db_record317[$col->name] : '';
            // echo "<pre>";print_r($db_record317); echo "<pre>";
            // exclude EXCEPTIONS, primary keys, auto_incrementing fields, timestamps
         if(!in_array($col->name,$exceptions))
             {
               
                // after all that, if field has been created, build final <li> output
               
                    $fields[$count] = "<th>\n";
                  
                    if($short_name != '')
                    {
                        $fields[$count] .= ucwords($short_name);
                    }
                   
                    else
                    { $name317="";
						 if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                        $fields[$count] .= $name317;
                    }
                    
                   
                    $fields[$count] .= "</th>\n";
                    
                    $count++;
                
            } 
        }
		$head=$fields;
		
	    $CONTENT="";
        foreach($db_record317 as $t)
        {
		
                $CONTENT.="<tr>";
                    
                    foreach($t as $key=>$cb)
                    {
						if(!in_array($key,$exceptions)){
						 // echo "<pre>"; print_r($cb);echo "</pre>";
                    $CONTENT.="<td>";     
                    $CONTENT.=$cb;     
                    $CONTENT.="</td>";
						}					
                } 
				$CONTENT.="</tr>";
           
        }
       
        // ok, we're done
        $output = '<table id="example" class="display table" cellspacing="0" width="100%">';
		$output.="<thead>";
		
		$output.=implode("\n",$head);;
		$output.="</thead>";
		$output.="<tbody>";
		$output.= $CONTENT;	
		$output.="</tbody>";
		$output.="<tfoot>";
		
		$output.=implode("\n",$head);;
		$output.="</tfoot>";
       // $output .= "\n".'<li class="btnHolder"><input type="submit" value="Submit" /></li>'."\n";
        $output .= '</table>';
        
        return $output;
        
    }

}
// datatable form Vehicle  
function form_datatable_Vehicle($table = null, $db_record317 = null, $exceptions = array(), $vocab = array())
{


    // table name required
    if(!is_null($table))
    {
        // get CI super object
        $ci =& get_instance();

        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field)
        {
           
           $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        
        // default EXCEPTIONS
        // is merged with passed $exceptions array
         $default_exceptions = array(
            'updatedDtm',
            'updatedBy',
            'createdDtm',
            'isDeleted',
            'gst_tax_identification_number',
            'gst_tax_issuing_country',
            'fiscal_year',
            'xfiscal_year',
            'org_id',
            'xorg_id',
            'xcreate_date_time',
            'xchange_date_time',
            'xcreate_user',
            'xchange_user',
            'xstation_id',
            'createdBy'
        );
        $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions;
        
        // default VOCAB list
        // is merged with passed $vocab array
   $default_vocab = array();
    
        $vocab = (!empty($vocab) AND is_array($vocab)) ? array_merge($vocab,$default_vocab) : $default_vocab;
        
        // db record
     
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields = array();
        $form_multipart = false;
        $joined_tables = array();
            
        foreach($q->result() as $field)
        {
			// echo "<pre>"; print_r($field);echo "</pre>";
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            
            // get field's db record (if passed)
            $field_db_record317 = (isset($db_record317[$col->name])) ? $db_record317[$col->name] : '';
            // echo "<pre>";print_r($db_record317); echo "<pre>";
            // exclude EXCEPTIONS, primary keys, auto_incrementing fields, timestamps
         if(!in_array($col->name,$exceptions))
             {
               
                // after all that, if field has been created, build final <li> output
               
                    $fields[$count] = "<th>\n";
                  
                    if($short_name != '')
                    {
                        $fields[$count] .= ucwords($short_name);
                    }
                   
                    else
                    { $name317="";
						 if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                        $fields[$count] .= $name317;
                    }
                    
                   
                    $fields[$count] .= "</th>\n";
                    
                    $count++;
                
            } 
        }
		$head=$fields;
		
	    $CONTENT="";
        foreach($db_record317 as $t)
        {
		
                $CONTENT.="<tr>";
                    
                    foreach($t as $key=>$cb)
                    {
						if(!in_array($key,$exceptions)){
						 // echo "<pre>"; print_r($cb);echo "</pre>";
                    $CONTENT.="<td>";     
                    $CONTENT.=$cb;     
                    $CONTENT.="</td>";
						}					
                } 
				$CONTENT.="</tr>";
           
        }
       
        // ok, we're done
        $output = '<table id="example" class="display table" cellspacing="0" width="100%">';
		$output.="<thead>";
		
		$output.=implode("\n",$head);;
		$output.="</thead>";
		$output.="<tbody>";
		$output.= $CONTENT;	
		$output.="</tbody>";
		$output.="<tfoot>";
		
		$output.=implode("\n",$head);;
		$output.="</tfoot>";
       // $output .= "\n".'<li class="btnHolder"><input type="submit" value="Submit" /></li>'."\n";
        $output .= '</table>';
        
        return $output;
        
    }

function Fform_auto_fields($table = null, $db_record = null, $exceptions = array(), $vocab = array(), $col1)
{
    // table name required
    if(!is_null($table))
    {
        // get CI super object
        $ci =& get_instance();

        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field)
        {
           
           $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        
        // default EXCEPTIONS
        // is merged with passed $exceptions array
        $default_exceptions = array(
               'updatedDtm',
            'updatedBy',
            'createdDtm',
            'isDeleted',
            'gst_tax_identification_number',
            'gst_tax_issuing_country',
            'fiscal_year',
            'xfiscal_year',
            'org_id',
            'xorg_id',
            'xcreate_date_time',
            'xchange_date_time',
            'xcreate_user',
            'xchange_user',
            'xstation_id',
            'createdBy'
        );
        $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions;
        
        // default VOCAB list
        // is merged with passed $vocab array
   $default_vocab = array();
       /*           'email' => 'Email',
            'pass' => 'Password',
            'fname' => 'First Name',
            'lname' => 'Last Name',
            'addr' => 'Address',
            'city' => 'City',
            'st' => 'State',
            'zip' => 'Zip',
            'phone' => 'Phone',
            'about' => 'About'
        ); */
        $vocab = (!empty($vocab) AND is_array($vocab)) ? array_merge($vocab,$default_vocab) : $default_vocab;
        
        // db record
        if(!is_null($db_record))
        {
            $db_record = $db_record->row_array();
        }
        
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields = array();
        $form_multipart = false;
        $joined_tables = array();
            
        foreach($q->result() as $field)
        {
			// echo "<pre>"; print_r($field);echo "</pre>";
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            
            // get field's db record (if passed)
            $field_db_record = (isset($db_record[$col->name])) ? $db_record[$col->name] : '';


            // exclude EXCEPTIONS, primary keys, auto_incrementing fields, timestamps
        
			 if($col->primary == 0 AND $col->auto_increment == 0 AND $col->type != 'timestamp' AND !in_array($col->name,$exceptions))
              {
				// echo  $field_db_record ; echo "<br>";
                if($col->type == 'varchar')
                // VARCHAR
                {
                    $field_output .= '<input class="form-control " type="'.($col->name == 'pass' ? 'password' : 'text').'" name="'.$col->name.'" value="'.$field_db_record.'" class="" />';
                }
                elseif($col->type == 'text')
                // TEXT
                {
                    $field_output .= '<textarea  class="form-control " name="'.$col->name.'" class="">'.$field_db_record.'</textarea>';
                }
                elseif($col->type == 'int')
                // INTEGER
                {   
				    if($col->primary == 1 )
                // DECIMALS and FLOATS
                    {
                    $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'"class="numeric" />';
                     }
					 else {
                    $short_name = rtrim($col->name,'_id');
                    $join_table = false;
                    
                    // check if field has corresponding table
                    // example: cat_id will have table "cats" or "{$table}_cats"
                    if($ci->db->table_exists($short_name.'s'))
                    {
                        $join_table = $short_name.'s';
                    }
                    elseif($ci->db->table_exists($table.'_'.$short_name.'s'))
                    {
                        $join_table = $table.'_'.$short_name.'s';
                    }
                    elseif($ci->db->table_exists($table.'_'.$short_name))
                    {
                        $join_table = $table.'_'.$short_name;
                    }
                    
                    // if table found, create dropdown
                    if($join_table)
                    {
                        $joined_tables[] = $join_table; // this is used AFTER the loop to exlude this table when looking for lookup tables
                        
                        $q = $ci->db->get($join_table);
                        $field_output .= form_dropdown($col->name,$q,$field_db_record);
                    }
                    // otherwise, create input field
                    else
                    {
                        $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'" class="numeric" />';
                    }
                    }
                }
                elseif($col->type == 'tinyint' AND $col->length == 1)
                // TINYINT (bool)
                {
                    $field_output .= "<ul>\n";
                    $field_output .= '<li><input class="form-control " type="radio" name="'.$col->name.'" value="1" class="checkbox"'.($field_db_record === '1' ? ' checked="checked"' : '').' /><span>Yes</span></li>'."\n";
                    $field_output .= '<li><input class="form-control " type="radio" name="'.$col->name.'" value="0" class="checkbox"'.($field_db_record === '0' ? ' checked="checked"' : '').' /><span>No</span></li>'."\n";
                    $field_output .= "</ul>\n";
                }
                elseif($col->type == 'decimal' OR $col->type == 'float')
                // DECIMALS and FLOATS
                {
                    
                }
                elseif($col->type == 'date' OR $col->type == 'timestamp')
                // DATES and TIMESTAMPS
                {
                    $field_output .= '<input class="form-control " type="text" name="'.$col->name.'" value="'.$field_db_record.'" class="date" />';
                }
                
                // after all that, if field has been created, build final <li> output
                if($field_output != '')
                {
                    $fields[$count] = '<div class="form-group '.$col1.'">';
                    $fields[$count] .= '<label class="text-left" '.$front.'>';
                    if($short_name != '')
                    {
                        $fields[$count] .= ucwords($short_name);
                    }
                    elseif(isset($vocab[$col->name]))
                    {
                        $fields[$count] .= $vocab[$col->name ];
                    }
                    else
                    { $name317="";
						 if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                        $fields[$count] .= $name317;
                    }
                    $fields[$count] .= '</label>';
                    $fields[$count] .= '<div class="clearfix">'.$field_output.'</div>';
                    $fields[$count] .= '</div>';
                    
                    $count++;
                }
            }
			elseif($col->primary == 1 AND $col->auto_increment == 1 AND  $field_db_record!==''){
				     $field_output .= '<input class="form-control " type="hidden" name="ex[value]" value="'.$field_db_record.'" class="date" /><input class="form-control " type="hidden" name="ex[name]" value="'.$col->name.'" class="date" />';
					 if($field_output != '')
                {
                    $fields[$count] = '<div class="form-group '.$col1.'">';
                  
                    $fields[$count] .= '<div class="clearfix">'.$field_output.'</div>';
                    $fields[$count] .= '</div>';
                    
                    $count++;
                }
			}
			
        }
        
        // before we wrap this up, let's check for
        // lookup tables related to this form
        $tables = $ci->db->list_tables();
        foreach($tables as $t)
        {
            // related tables will include original table's name
            // but we obviously want to exclude the original table,
            // already joined tables and bridge tables
            if(strpos($t,$table) !== FALSE AND $t != $table AND !in_array($t, $joined_tables) AND strpos($t,'_bridge') === FALSE)
            {
                $lookup_field_output = "<ul>\n";
                $q = $ci->db->get($t);
                if($q->num_rows() > 0)
                {
                    $bridged = array();
                            
                    // if db record passed, check bridge table for relational data
                    if(isset($db_record['id']) AND $ci->db->table_exists($t."_bridge"))
                    {
                        // get bridged records
                        $bridge = $ci->db->where($table[0]."id",$db_record['id'])->get($t."_bridge");
                        if($bridge->num_rows() > 0)
                        {
                            $bridged = array();
                            foreach($bridge->result() as $b)
                            {
                                $bridged[] = $b->id;
                            }
                        }
                    }
                    
                    foreach($q->result() as $cb)
                    {
                        $checked = (in_array($cb->id,$bridged)) ? 'checked="checked" ' : '';
                        $lookup_field_output .= '<li><input type="checkbox" value="'.$cb->id.'" class="checkbox" '.$checked.'/><span>'.$cb->name.'</span></li>'."\n";
                    }
                    $lookup_field_output .= "</ul>\n";
                
                    $fields[$count] = "<li>\n";
                    $fields[$count] .= "<label>".ucwords(str_replace('_',' ',ltrim(ltrim($t,$table),'_')))."</label>\n";
                    $fields[$count] .= "<div>\n".$lookup_field_output."\n</div>\n";
                    $fields[$count] .= "</li>\n";
                
                    $count++;
                }
            }
        }
        
        // ok, we're done
        $output = '<div class="box-header">
                        <h3 class="box-title">FORM</h3>
                    </div>';
        $output .= '<div class="box-body box ">';
        $output .= implode("\n",$fields);
        $output .= "\n".'</div><div class="box-footer">
                            <input type="hidden" class="btn btn-primary" value="'.$table.'" name="table">  <input type="hidden" class="btn btn-primary" value="'.$redirect.'" name="table"><input type="submit" class="btn btn-primary" value="Submit">
                            <!--input type="reset" class="btn btn-default" value="Reset"-->
                        '."\n";
        $output .= '</div>';
        
        return $output;
        
    }

}

function po_notification() {
	$ci =& get_instance();

	$ci->db->select('po.*,v.name as vendor_name,v.email as email');
	$ci->db->join('tbl_vendor v', 'v.id = po.vendor_id');
	$ci->db->where('po.status','new');
	$ci->db->where('po.is_read','0');
	$data = $ci->db->get('tbl_purchase_order po')->result();
	return $data;	
} 

function get_location($location_id) {
	$ci =& get_instance();

	$ci->db->select('*');
	$ci->db->where('id',$location_id);
	$data = $ci->db->get('city po')->row();
	return $data;	
} 


}
?>