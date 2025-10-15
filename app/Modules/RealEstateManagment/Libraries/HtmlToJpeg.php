<?php

namespace App\Libraries;

use Exception;
use ZipArchive;

class HtmlToJpeg
{
    private $config = [];
    private $htmlContents = [];

    public function __construct()
    {
        $this->config = [
            'folder' => 'temp',
            'action_url' => 'download',
            'hidden_image_names' => 'img_values',
            'content_class_name' => 'htmltojpeg-container',
            'form_id' => 'myForm',
            'download_button_label' => 'Save and Download Images',
            'append_scripts' => [
                'js/render.js',
            ],
        ];
    }

    public function output()
    {
        $output = '<form id="' . $this->config['form_id'] . '" action="' . site_url($this->config['action_url']) . '" method="POST">';

        foreach ($this->htmlContents as $i => $htm) {
            $output .= '<div class="' . $this->config['content_class_name'] . '" id="page-' . $i . '">' . $htm . '</div>';
        }

        $output .= '<button type="submit">' . $this->config['download_button_label'] . '</button>';
        $output .= '</form>';

        $output .= "<script>"
            . '   var hidden_image_names = "' . $this->config['hidden_image_names'] . '";'
            . '   var content_class_name = "' . $this->config['content_class_name'] . '";'
            . '   var form_id = "' . $this->config['form_id'] . '";'
            . "</script>";

        $output .= $this->appendJsFiles();

        return $output;
    }

    public function renderHtml($html = '')
    {
        $this->htmlContents[] = $html;
    }

    public function renderView($src = '')
    {
        try {
            if (!file_exists($src)) {
                throw new Exception($src . ' does not exist');
            } else {
                ob_start();
                include($src);
                $content = ob_get_contents();
                ob_end_clean();
            }
        } catch (Exception $e) {
            echo "Message : " . $e->getMessage();
            echo "Code : " . $e->getCode();
            die();
        }

        return $this->renderHtml($content);
    }

    public function download()
    {
        $zipname = $this->saveImages();

        if ($zipname == "") {
            echo "error";
            die;
        }

        $zipPath = WRITEPATH . 'uploads/' . $zipname;

        header('Content-Type: application/zip');
        header('Content-disposition: attachment; filename=' . $zipname);
        header('Content-Length: ' . filesize($zipPath));
        readfile($zipPath);
    }

    public function saveImages()
    {
        $posts = $this->request->getPost($this->config['hidden_image_names']) ?? [];

        if (empty($posts)) {
            return "";
        }

        $imagePrefix = uniqid(rand(), true);
        $zipname = uniqid(rand(), true) . '.zip';

        foreach ($posts as $key => $post) {
            $files[] = $this->base64ToJpeg($post, $imagePrefix . '-' . $key . '.jpg', $this->config['folder']);
        }

        if (!$this->createZip($files, $zipname, $this->config['folder'])) {
            return "";
        }

        return $zipname;
    }

    private function base64ToJpeg($base64String, $outputFile, $folder = "")
    {
        $ifp = fopen($folder . '/' . $outputFile, "wb");
        $data = explode(',', $base64String);

        fwrite($ifp, base64_decode($data[1]));
        fclose($ifp);

        return $outputFile;
    }

    private function createZip($files = [], $destination = '', $folder = "")
    {
        $validFiles = [];

        if (is_array($files)) {
            foreach ($files as $file) {
                if (file_exists($folder . '/' . $file)) {
                    $validFiles[] = $file;
                }
            }
        }

        if (count($validFiles)) {
            $zip = new ZipArchive();
            if ($zip->open(WRITEPATH . 'uploads/' . $destination, ZipArchive::CREATE) !== true) {
                return false;
            }

            foreach ($validFiles as $file) {
                $zip->addFile($folder . '/' . $file, $file);
            }

            $zip->close();

            return true;
        } else {
            return false;
        }
    }

    private function appendJsFiles()
    {
        $htm = '';
        $scripts = $this->config['append_scripts'];

        foreach ($scripts as $script) {
            $htm .= '<script src="' . $script . '"></script>';
        }

        return $htm;
    }

    public function setConfig($key, $value = "")
    {
        $this->config[$key] = $value;
    }
}
