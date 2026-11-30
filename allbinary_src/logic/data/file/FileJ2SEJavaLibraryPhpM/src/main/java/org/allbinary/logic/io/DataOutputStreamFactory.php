<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class DataOutputStreamFactory extends \java\lang\Object_ {
    public static $jci_DataOutputStreamFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DataOutputStreamFactory) {
            return;
        }
        self::$jci_DataOutputStreamFactory = true;
        self::$instance = (new \org\allbinary\logic\io\DataOutputStreamFactory())->jinit_DataOutputStreamFactory_0();
    }

    public function initFields_DataOutputStreamFactory() {
        return $this;
    }

    public function jinit_DataOutputStreamFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DataOutputStreamFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceForAbFile_1($file) {
        $idFileOutputStream = \org\allbinary\logic\io\AbFileOutputStream::createFromAbFile_1($file);
        $idOutData = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($idFileOutputStream);
        return $idOutData;
    }
    public function getInstance_2($filePath, $fileName) {
        $fileStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
        $fileOutputStream = $fileStreamFactory->getFileOutputStreamInstance_2($filePath, $fileName);
        $idOutData = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($fileOutputStream);
        return $idOutData;
    }
}

\org\allbinary\logic\io\DataOutputStreamFactory::jclinit();

