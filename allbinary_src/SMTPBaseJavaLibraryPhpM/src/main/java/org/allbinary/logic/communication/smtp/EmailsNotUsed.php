<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp;

class EmailsNotUsed extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $emailInfoVector = null;
    public static $jci_EmailsNotUsed = false;

    public static function jclinit() {
        if (self::$jci_EmailsNotUsed) {
            return;
        }
        self::$jci_EmailsNotUsed = true;
    }

    public function initFields_EmailsNotUsed() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_EmailsNotUsed_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailsNotUsed();
        $this->emailInfoVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'toXmlNode');
            }
            $node = $document->createElement_1(\org\allbinary\logic\communication\smtp\EmailData::$NAME);
            $size = $this->emailInfoVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $email = $this->emailInfoVector->get_1($index);
                $emailNode = $email->toXmlNode_1($document);
                if (($emailNode !== null)) {
                    $node->appendChild_1($emailNode);
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                $this->logUtil->putF_3($this->commonStrings->END, $this, 'toXmlNode()');
            }
            return $node;
        } catch (\Throwable $jxN70534) {
            $jcN70534 = \JR::caught($jxN70534);
            if (($jcN70534 instanceof \java\lang\Exception)) {
                $e = $jcN70534;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlNode()', $e);
            }
            $error = 'Error Processing Order.  Please contact us if error persists.<p/>';
            return \org\allbinary\data\tree\dom\BasicErrorNodeUtil::get_2($document, $error);
            } else {
                throw $jxN70534;
            }
        }
    }
}

\org\allbinary\logic\communication\smtp\EmailsNotUsed::jclinit();

