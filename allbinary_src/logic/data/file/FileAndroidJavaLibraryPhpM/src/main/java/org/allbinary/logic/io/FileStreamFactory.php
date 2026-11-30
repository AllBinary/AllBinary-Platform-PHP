<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class FileStreamFactory extends \java\lang\Object_ {
    public $context = null;
    public static $jci_FileStreamFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_FileStreamFactory) {
            return;
        }
        self::$jci_FileStreamFactory = true;
        self::$SINGLETON = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_FileStreamFactory() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$SINGLETON, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$SINGLETON = (new \org\allbinary\logic\io\FileStreamFactory())->jinit_FileStreamFactory_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0());
        }
        return self::$SINGLETON;
    }
    public function jinit_FileStreamFactory_1($context) {
        $this->jinit_Object_0();
        $this->initFields_FileStreamFactory();
        $this->context = $context;
        return $this;
    }
    public function getFileInputStreamInstance_2($path, $fileName) {
        return (new \org\allbinary\logic\io\AbFileInputStream())->jinit_AbFileInputStream_1($this->getContext_0()->openFileInput_1($fileName));
    }
    public function getFileOutputStreamInstance_2($path, $fileName) {
        $context = $this->getContext_0();
        $context->deleteFile_1($fileName);
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1($context->openFileOutput_2($fileName, 0));
    }
    public function delete_2($path, $fileName) {
        $this->getContext_0()->deleteFile_1($fileName);
    }
    public function getContext_0() {
        return $this->context;
    }
}

\org\allbinary\logic\io\FileStreamFactory::jclinit();

