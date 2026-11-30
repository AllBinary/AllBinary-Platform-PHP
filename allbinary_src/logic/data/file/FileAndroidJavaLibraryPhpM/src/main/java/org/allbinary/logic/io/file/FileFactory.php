<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileFactory extends \java\lang\Object_ {
    public $context = null;
    public static $jci_FileFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_FileFactory) {
            return;
        }
        self::$jci_FileFactory = true;
        self::$SINGLETON = (new \org\allbinary\logic\io\file\FileFactory())->jinit_FileFactory_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0());
    }

    public function initFields_FileFactory() {
        return $this;
    }
    public function jinit_FileFactory_1($context) {
        $this->jinit_Object_0();
        $this->initFields_FileFactory();
        $this->context = $context;
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function isFile_1($path) {
        try {
            $this->context->openFileInput_1($path);
            return true;
        } catch (\Throwable $jxN68149) {
            $jcN68149 = \JR::caught($jxN68149);
            if (($jcN68149 instanceof \java\io\FileNotFoundException)) {
                $e = $jcN68149;
            return false;
            } else {
                throw $jxN68149;
            }
        }
    }
    public function getContext_0() {
        return $this->context;
    }
    public function getFile_1($filePath) {
        return \org\allbinary\logic\io\file\AbFile::createAbFileFromRawPath_1($filePath);
    }
    public function getInstance_2($file, $childFilePath) {
        return \org\allbinary\logic\io\file\AbFile::createAbFileWithChild_2($file, $childFilePath);
    }
}

\org\allbinary\logic\io\file\FileFactory::jclinit();

