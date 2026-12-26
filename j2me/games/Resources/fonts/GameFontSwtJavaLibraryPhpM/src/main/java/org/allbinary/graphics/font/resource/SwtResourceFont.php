<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\font\resource;

class SwtResourceFont extends \java\lang\Object_ {
    public $logUtil = null;
    public $INSTALL = null;
    public static $jci_SwtResourceFont = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SwtResourceFont) {
            return;
        }
        self::$jci_SwtResourceFont = true;
        self::$instance = (new \org\allbinary\graphics\font\resource\SwtResourceFont())->jinit_SwtResourceFont_0();
    }

    public function initFields_SwtResourceFont() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->INSTALL = 'install';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SwtResourceFont_0() {
        $this->jinit_Object_0();
        $this->initFields_SwtResourceFont();
        return $this;
    }
    public function install_2($name, $resource) {
        try {
            $path = $this->getFile_1($resource)->getPath_0();
            $loaded = \JR::arr([false]);
            \org\microemu\app\ui\swt\SwtDeviceComponent::syncExec_1((new \org\allbinary\graphics\font\resource\SwtResourceFont_SwtResourceFont_Anon_install_1())->jinit_SwtResourceFont_SwtResourceFont_Anon_install_1_2($loaded, $path));
            if ((!$loaded[0])) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($path));
            }
            \org\microemu\device\swt\SwtFontManager::setFaceName_1($name);
            (\org\microemu\device\DeviceFactory::getDevice_0()->getFontManager_0())->init_0();
        } catch (\Throwable $jxN90514) {
            $jcN90514 = \JR::caught($jxN90514);
            if (($jcN90514 instanceof \java\lang\Exception)) {
                $e = $jcN90514;
            $this->logUtil->put_4(\org\allbinary\string\CommonStrings::getInstance_0()->EXCEPTION, $this, $this->INSTALL, $e);
            } else {
                throw $jxN90514;
            }
        }
    }
    public function getFile_1($resource) {
        $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
        $inputStream = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceAsStream_1($resource);
        try {
            $buffer = \JR::newArray(8192, 0);
            $size = $inputStream->read_1($buffer);
            while (($size > 0)) {
                $outputStream->write_3($buffer, 0, $size);
                $size = $inputStream->read_1($buffer);
            }
        } finally {
            $inputStream->close_0();
        }
        $fontAsBytes = $outputStream->toByteArray_0();
        $file = (new \java\io\File())->jinit_File_2(\java\lang\System::getProperty_1('java.io.tmpdir'), (('allbinary_' . \JR::s(\JS::substring_1($resource, 1))) . '.ttf'));
        if (($file->length_0() != \count($fontAsBytes))) {
            $fileOutputStream = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($file);
            try {
                $fileOutputStream->write_1($fontAsBytes);
            } finally {
                $fileOutputStream->close_0();
            }
        }
        return $file;
    }
}

class SwtResourceFont_SwtResourceFont_Anon_install_1 extends \java\lang\Object_ implements \java\lang\Runnable {
    public $loaded = null;
    public $path = null;
    public static $jci_SwtResourceFont_SwtResourceFont_Anon_install_1 = false;

    public static function jclinit() {
        if (self::$jci_SwtResourceFont_SwtResourceFont_Anon_install_1) {
            return;
        }
        self::$jci_SwtResourceFont_SwtResourceFont_Anon_install_1 = true;
    }

    public function initFields_SwtResourceFont_SwtResourceFont_Anon_install_1() {
        return $this;
    }
        public function jinit_SwtResourceFont_SwtResourceFont_Anon_install_1_2($loaded, $path) {
            $this->jinit_Object_0();
            $this->initFields_SwtResourceFont_SwtResourceFont_Anon_install_1();
            $this->loaded = $loaded;
            $this->path = $path;
            return $this;
        }
        public function run_0() {
            $this->loaded[0] = \org\eclipse\swt\widgets\Display::getCurrent_0()->loadFont_1($this->path);
        }
}

\org\allbinary\graphics\font\resource\SwtResourceFont::jclinit();
\org\allbinary\graphics\font\resource\SwtResourceFont_SwtResourceFont_Anon_install_1::jclinit();

