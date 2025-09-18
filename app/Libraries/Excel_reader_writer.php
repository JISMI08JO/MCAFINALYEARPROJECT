<?php
/*******************************************************************************
* PDF                                                                         *
*                                                             *
*******************************************************************************/
    // if (!defined('BASEPATH')) exit('No direct script access allowed');
    require_once APPPATH . "third_party/PHPExcel/Classes/PHPExcel.php";
    include APPPATH . "third_party/PHPExcel/Classes/PHPExcel/IOFactory.php";
    class Excel_reader_writer extends PhpExcel {
        private $objWriter;
        private $objReader;
        public function __construct() {
            parent::__construct();
        }
        
        public function get_sheet_data($file_path) {
            /** PHPExcel_IOFactory */
            
            $this->objReader = PHPExcel_IOFactory::createReaderForFile($file_path);
            $this->objReader->setReadDataOnly(true);
            $objPHPExcel = $this->objReader->load($file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            return $sheetData;
        }
        
        public function generate_excel_file($file_name, $download = FALSE) {
            $this->objWriter = PHPExcel_IOFactory::createWriter($this, 'Excel5');  
            if(!$download) {
                $this->objWriter->save($file_name);
            }
            
        }
        public function download_generated_excel($file_name) {
            header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
            header("Content-Disposition: attachment; filename=\"".$file_name."\"");
            header("Cache-Control: max-age=0");
            $this->generate_excel_file($file_name, TRUE);
            $this->objWriter->save("php://output");
        }
    }