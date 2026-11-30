<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ViewHelper extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\TransformInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $abeClientInformation = null;
    public $componentInterface = null;
    public $NO_TYPE = 0;
    public static $jci_ViewHelper = false;

    public static function jclinit() {
        if (self::$jci_ViewHelper) {
            return;
        }
        self::$jci_ViewHelper = true;
    }

    public function initFields_ViewHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        $this->NO_TYPE = 0;
        return $this;
    }
    public function jinit_ViewHelper_2($hashMap, $pageContext) {
        $this->jinit_Object_0();
        $this->initFields_ViewHelper();
        $this->componentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $hashMap, $pageContext);
        return $this;
    }
    public function getTypeId_0() {
        return $this->NO_TYPE;
    }
    public function view_0() {
        try {
            return $this->componentInterface->view_0();
        } catch (\Throwable $jxN70735) {
            $jcN70735 = \JR::caught($jxN70735);
            if (($jcN70735 instanceof \java\lang\Exception)) {
                $e = $jcN70735;
            $error = 'Failed to View: ';
            if (($this->componentInterface !== null)) {
                $error = (\JR::str($error) . \JR::s(\JR::getClass($this->componentInterface)->getName_0()));
            } else {
                $error = (\JR::str($error) . 'Unknown');
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70735;
            }
        }
    }
    public function toXmlDoc_0() {
        try {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Hmm: ' . \JR::str($this->componentInterface->getTransformDocumentInterface_0()->getDoc_0()))));
        } catch (\Throwable $jxN71095) {
            $jcN71095 = \JR::caught($jxN71095);
            if (($jcN71095 instanceof \java\lang\Exception)) {
                $e = $jcN71095;
            $error = 'Failed to View: ';
            if (($this->componentInterface !== null)) {
                $error = (\JR::str($error) . \JR::s(\JR::getClass($this->componentInterface)->getName_0()));
            } else {
                $error = (\JR::str($error) . 'Unknown');
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71095;
            }
        }
    }
    public function getViewObject_0() {
        return $this->componentInterface;
    }
    public function getTransformInfoInterface_0() {
        return $this->componentInterface->getTransformInfoInterface_0();
    }
    public function getTransformDocumentInterface_0() {
        return null;
    }
    public function setTransformDocumentInterface_1($viewDocumentInterface) {
        return;
    }
}

\taghelpers\ViewHelper::jclinit();

