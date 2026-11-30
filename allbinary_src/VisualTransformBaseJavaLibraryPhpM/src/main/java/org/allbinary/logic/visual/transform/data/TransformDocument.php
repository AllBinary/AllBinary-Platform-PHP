<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\data;

class TransformDocument extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\data\TransformDocumentInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $baseNode = null;
    public $document = null;
    public static $jci_TransformDocument = false;

    public static function jclinit() {
        if (self::$jci_TransformDocument) {
            return;
        }
        self::$jci_TransformDocument = true;
    }

    public function initFields_TransformDocument() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_TransformDocument_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformDocument();
        try {
            $this->document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
            $allbinaryNode = $this->document->createElement_1('allbinary');
            $this->baseNode = $allbinaryNode;
            $this->document->appendChild_1($this->baseNode);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->putF_3($this->log_0(), $this, $this->commonStrings->CONSTRUCTOR);
            }
        } catch (\Throwable $jxN69244) {
            $jcN69244 = \JR::caught($jxN69244);
            if (($jcN69244 instanceof \java\lang\Exception)) {
                $e = $jcN69244;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69244;
            }
        }
        return $this;
    }
    public function getBaseNode_0() {
        return $this->baseNode;
    }
    public function getDoc_0() {
        return $this->document;
    }
    public function log_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if (($this->baseNode !== null)) {
            $stringBuffer->append_1('BaseNode: ');
            $stringBuffer->append_1($this->baseNode->getNodeName_0());
        } else {
            $stringBuffer->append_1('Log-Error: BaseNode is Null');
        }
        $stringBuffer->append_1("\nDocument: ");
        $stringBuffer->append_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->document));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\visual\transform\data\TransformDocument::jclinit();

