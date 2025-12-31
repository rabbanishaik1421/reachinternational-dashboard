<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
function ddump($data) {
    echo "==========>>>>>>>> <pre>"; print_r($data); exit;
}

function convert_minutes_to_formatted_hour($mins) {
 $data['hours'] = intdiv($mins, 60);   
$data['mins'] = $mins % 60;   
$data['time'] = str_pad($data['hours'],2,"0", STR_PAD_LEFT) ."Hrs ".str_pad($data['mins'],2,"0", STR_PAD_LEFT) ."Min";
return $data['time'];            
}

if ( ! function_exists('getIndianCurrency'))
{
	function getIndianCurrency(float $number, $currencyType) {
		// Words for numbers
		$words = array(0 => '', 1 => 'one', 2 => 'two',
			3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
			7 => 'seven', 8 => 'eight', 9 => 'nine',
			10 => 'ten', 11 => 'eleven', 12 => 'twelve',
			13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
			16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
			19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
			40 => 'forty', 50 => 'fifty', 60 => 'sixty',
			70 => 'seventy', 80 => 'eighty', 90 => 'ninety');

		// Common function to convert two-digit numbers
		$convertTwoDigit = function($num) use ($words) {
			if ($num < 21) return $words[$num];
			return $words[floor($num / 10) * 10] . ($num % 10 ? ' ' . $words[$num % 10] : '');
		};

		// Round and split into integer and decimal parts
		$integerPart = floor($number);
		$decimalPart = round(($number - $integerPart) * 100);

		if ($currencyType == "DOLLAR" || $currencyType == "EURO") {
			// Convert integer part
			$result = '';
			if ($integerPart == 0) {
				$result = 'Zero';
			} else {
				$num = $integerPart;
				$levels = array('', 'thousand', 'million', 'billion');
				$levelIndex = 0;
				while ($num > 0) {
					$chunk = $num % 1000;
					if ($chunk > 0) {
						$chunkWords = '';
						$hundreds = floor($chunk / 100);
						$tens = $chunk % 100;
						if ($hundreds > 0) {
							$chunkWords .= $words[$hundreds] . ' hundred';
							if ($tens > 0) {
								$chunkWords .= ' and ';
							}
						}
						$chunkWords .= $convertTwoDigit($tens);
						$result = $chunkWords . ' ' . $levels[$levelIndex] . ' ' . $result;
					}
					$num = floor($num / 1000);
					$levelIndex++;
				}
			}

			// Convert decimal part
			$decimalWords = $decimalPart > 0 ? $convertTwoDigit($decimalPart) . ' Cents' : 'Zero Cents';
			$currencyLabel = ($currencyType == "DOLLAR") ? "Dollars" : "Euro";

			return "<b>$currencyLabel : </b> " . ucwords(trim($result)) . " and " . $decimalWords;
		} else {
			// Indian Rupees conversion
			$decimal = round($number - ($no = floor($number)), 2) * 100;
			$hundred = null;
			$digits_length = strlen($no);
			$i = 0;
			$str = array();
			$digits = array('', 'hundred', 'thousand', 'lakh', 'crore');

			while ($i < $digits_length) {
				$divider = ($i == 2) ? 10 : 100;
				$number = floor($no % $divider);
				$no = floor($no / $divider);
				$i += $divider == 10 ? 1 : 2;
				if ($number) {
					$plural = (($counter = count($str)) && $number > 9) ? 's' : null;
					$hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
					$str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred :
						$words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
				} else {
					$str[] = null;
				}
			}
			$Rupees = implode('', array_reverse($str));
			$paise = ($decimal > 0) ? "And " . $convertTwoDigit($decimal) . " Paise" : '';
			return "<b>Rupees : </b> " . ucwords(trim($Rupees)) . ' ' . $paise;
		}
	}


	function getIndianCurrency2(float $number)
	{
		$decimal = round($number - ($no = floor($number)), 2) * 100;
		$hundred = null;
		$digits_length = strlen($no);
		$i = 0;
		$str = array();
		$words = array(0 => '', 1 => 'one', 2 => 'two',
			3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
			7 => 'seven', 8 => 'eight', 9 => 'nine',
			10 => 'ten', 11 => 'eleven', 12 => 'twelve',
			13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
			16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
			19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
			40 => 'forty', 50 => 'fifty', 60 => 'sixty',
			70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
		$digits = array('', 'hundred','thousand','lakh', 'crore');
		while( $i < $digits_length ) {
			$divider = ($i == 2) ? 10 : 100;
			$number = floor($no % $divider);
			$no = floor($no / $divider);
			$i += $divider == 10 ? 1 : 2;
			if ($number) {
				$plural = (($counter = count($str)) && $number > 9) ? 's' : null;
				$hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
				$str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
			} else $str[] = null;
		}
		$Rupees = implode('', array_reverse($str));
		$paise = 'and'. ($decimal > 0) ? ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';

		if($decimal > 0) {
			$paise = 'and '. ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise';
		} else {
			$paise = "";
		}
		
		$paise = 'and'. ($decimal > 0) ? ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
		//exit;
		return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
	}  

	function view_pdf_in_view($message,$po_number) {
		
		$CI     =& get_instance();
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
		$pdf->WriteHTML($message);

		$pdfFilePath = FCPATH."invoice/Invoice.pdf"; 
		//echo "In view pdf  view  ".FCPATH.'assets/pdf/'.$po_number.'.pdf';exit;
		//$pdf->Output($pdfFilePath, 'I'); 
		$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');

		ob_end_flush();
	}
        
        function download_logsheet($message,$logsheet_id) {
		
		$CI     =& get_instance();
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
		$pdf->WriteHTML($message);		
                
                $pdf->Output("logsheet.pdf",'D');
                    
		ob_end_flush();
	}
        
        function download_summarysheet($message, $logsheet_id, $name, $is_save = "") {
		
            $CI     =& get_instance();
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
            $pdf->WriteHTML($message);		
            if($is_save == "") {
            $pdf->Output($name.".pdf",'I');
            } else {
                $pdfFilePath = FCPATH."assets/summarysheet/".$logsheet_id.".pdf"; 
		//echo "In view pdf  view  ".FCPATH.'assets/pdf/'.$po_number.'.pdf';exit;
		//$pdf->Output($pdfFilePath, 'I'); 
		$pdf->Output($pdfFilePath, 'F');
            }

            ob_end_flush();
	}
        
        
        function view_pdf_in_view_test($message,$po_number) {
		
		$CI     =& get_instance();
		ob_start(); 
		ob_end_clean(); 
		
		$CI->load->library('Mypdfo');
		//define(PDF_MARGIN_TOP , '2');
		

		$pdf = new MYPDFO(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// fix heder height
		$pdf->SetTopMargin(2);

		//fix footer height
		$pdf->SetAutoPageBreak(TRUE, 8);
		
		// set font size
		$pdf->SetFontSize('10');
	
        $pdf->SetPrintHeader(false);
		$pdf->AddPage();
                
		$pdf->WriteHTML($message);

		$pdfFilePath = FCPATH."invoice/Invoice.pdf"; 
		//echo "In view pdf  view  ".FCPATH.'assets/pdf/'.$po_number.'.pdf';exit;
		$pdf->Output($pdfFilePath, 'I'); 
		//$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');

		ob_end_flush();
	}
        
        function isSunday($date) {
            $weekDay = date('w', strtotime($date));
            //return ($weekDay == 0 || $weekDay == 6);
            return ($weekDay == 0) ? ' [Sunday]' : '';
        }
}