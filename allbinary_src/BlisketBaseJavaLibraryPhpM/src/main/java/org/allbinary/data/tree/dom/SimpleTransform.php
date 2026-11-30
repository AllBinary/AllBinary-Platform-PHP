<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class SimpleTransform extends \java\lang\Object_ {
    public $xsltFilePath = null;
    public $dataFilePath = null;
    public static $jci_SimpleTransform = false;

    public static function jclinit() {
        if (self::$jci_SimpleTransform) {
            return;
        }
        self::$jci_SimpleTransform = true;
    }

    public function initFields_SimpleTransform() {
        return $this;
    }
    public function jinit_SimpleTransform_2($xsltFilePath, $dataFilePath) {
        $this->jinit_Object_0();
        $this->initFields_SimpleTransform();
        $this->xsltFilePath = $xsltFilePath;
        $this->dataFilePath = $dataFilePath;
        return $this;
    }
    public function transform_0() {
        $inputStream = (new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1(\org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($this->xsltFilePath));
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1((new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1(\org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($this->dataFilePath)));
        $result = \org\allbinary\data\tree\dom\XslHelper::getInstance_0()->translate_2((new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($inputStream), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))));
        return $result;
    }
}

\org\allbinary\data\tree\dom\SimpleTransform::jclinit();

