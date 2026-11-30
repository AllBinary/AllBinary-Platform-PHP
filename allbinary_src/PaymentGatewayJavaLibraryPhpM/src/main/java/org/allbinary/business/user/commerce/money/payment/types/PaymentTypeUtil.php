<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class PaymentTypeUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $PAYMENTGATEWAYFILEPATHSTRING = null;
    public $SHIPPINGMETHODSFILENAME = null;
    public $defaultName = null;
    public $paymentTypeVector = null;
    public static $jci_PaymentTypeUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaymentTypeUtil) {
            return;
        }
        self::$jci_PaymentTypeUtil = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil())->jinit_PaymentTypeUtil_0();
    }

    public function initFields_PaymentTypeUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->SHIPPINGMETHODSFILENAME = 'paymentGatewayTypes.xml';
        $this->defaultName = null;
        $this->paymentTypeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PaymentTypeUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTypeUtil();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $sep = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR;
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('generic');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('user');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('commerce');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('money');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('payment');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('gateway');
        $stringBuffer->append_1($sep);
        $this->PAYMENTGATEWAYFILEPATHSTRING = $stringBuffer->toString_0();
        return $this;
    }
    public function add_1($paymentType) {
        $this->paymentTypeVector->add_1($paymentType);
    }
    public function get_1($paymentTypeString) {
        $size = $this->paymentTypeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $paymentType = $this->paymentTypeVector->get_1($i);
            if ((\JS::compareTo_1($paymentType->getBasicPaymentType_0()->getName_0(), $paymentTypeString) == 0)) {
                return $paymentType;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unknown PaymentType: ' . \JR::s($paymentTypeString))));
    }
    public function initDefault_1($storeName) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
            $this->logUtil->putF_3(('initDefault Payment: ' . \JR::s($this->defaultName)), $this, 'initDefault');
        }
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->defaultName)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
            $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
            $stringBuffer->append_1($storeName);
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $stringBuffer->append_1($this->PAYMENTGATEWAYFILEPATHSTRING);
            $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), $this->SHIPPINGMETHODSFILENAME);
            $data = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1($abPath);
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($data);
            $nodeList = $document->getElementsByTagName_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewaysData::$NAME);
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $node = $nodeList->item_1($index);
                $defaultPaymentGatewayNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, $node->getChildNodes_0());
                $defaultPaymentGatewayNodeValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($defaultPaymentGatewayNode);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                    $this->logUtil->putF_3(('DefaultPaymentGatewayNodeValue: ' . \JR::s($defaultPaymentGatewayNodeValue)), $this, 'initDefault');
                }
                if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($defaultPaymentGatewayNodeValue))) {
                    $this->defaultName = $defaultPaymentGatewayNodeValue;
                }
            }
        }
    }
    public function getDefault_1($storeName) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'getDefault');
        }
        $this->initDefault_1($storeName);
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->defaultName))) {
            return $this->get_1($this->defaultName);
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Default: ' . \JR::s($this->defaultName))));
    }
    public function isContain_1($paymentType) {
        return $this->paymentTypeVector->contains_1($paymentType);
    }
    public function difference_1($a_PaymentTypeVector) {
        $diff = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $this->paymentTypeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $paymentType = $this->paymentTypeVector->get_1($i);
            if ((!$a_PaymentTypeVector->contains_1($paymentType))) {
                $diff->add_1($paymentType);
            }
        }
        return $diff;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::jclinit();

