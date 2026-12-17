<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom\document;

class DomDocumentFileHelper extends \java\lang\Object_ {
    public static $jci_DomDocumentFileHelper = false;

    public static function jclinit() {
        if (self::$jci_DomDocumentFileHelper) {
            return;
        }
        self::$jci_DomDocumentFileHelper = true;
    }

    public function initFields_DomDocumentFileHelper() {
        return $this;
    }
    public function jinit_DomDocumentFileHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DomDocumentFileHelper();
        return $this;
    }
    public static function createDocument_1($xmlFile) {
        try {
            return \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1(\org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($xmlFile));
        } catch (\Throwable $jxN71301) {
            $jcN71301 = \JR::caught($jxN71301);
            if (($jcN71301 instanceof \java\lang\Exception)) {
                $e = $jcN71301;
            throw \JR::t($e);
            } else {
                throw $jxN71301;
            }
        }
    }
    public static function save_2($file, $document) {
        $dataOutputStream = null;
        try {
            $copyTransformerFactory = \javax\xml\transform\TransformerFactory::newInstance_0();
            $copyTransformer = $copyTransformerFactory->newTransformer_0();
            $domSource = (new \javax\xml\transform\dom\DOMSource())->jinit_DOMSource_1($document);
            if ($file->isFile_0()) {
                $file->delete_0();
            }
            $file->createNewFile_0();
            $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($file);
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($dataOutputStream);
            $copyTransformer->transform_2($domSource, $streamResult);
            $dataOutputStream->flush_0();
        } catch (\Throwable $jxN71509) {
            $jcN71509 = \JR::caught($jxN71509);
            if (($jcN71509 instanceof \java\lang\Exception)) {
                $e = $jcN71509;
            throw \JR::t($e);
            } else {
                throw $jxN71509;
            }
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
        }
    }
}

\org\allbinary\data\tree\dom\document\DomDocumentFileHelper::jclinit();

