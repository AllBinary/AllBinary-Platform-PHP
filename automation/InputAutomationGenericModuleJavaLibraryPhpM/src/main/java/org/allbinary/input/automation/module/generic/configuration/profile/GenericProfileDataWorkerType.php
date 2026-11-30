<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile;

class GenericProfileDataWorkerType extends \java\lang\Object_ implements \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerTypeInterface {
    public $name = null;
    public static $jci_GenericProfileDataWorkerType = false;
    public static $hashMap = null;
    public static $SAVED_CAPTURE = null;
    public static $SCREEN_CAPTURE = null;
    public static $COMPARISON = null;
    public static $MOTION = null;

    public static function jclinit() {
        if (self::$jci_GenericProfileDataWorkerType) {
            return;
        }
        self::$jci_GenericProfileDataWorkerType = true;
        self::$hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        self::$SAVED_CAPTURE = \org\allbinary\input\automation\module\generic\configuration\profile\SavedCaptureGenericProfileDataWorkerType::$SAVED_CAPTURE;
        self::$SCREEN_CAPTURE = (new \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType())->jinit_GenericProfileDataWorkerType_1(('Screen ' . \JR::s(\org\allbinary\input\media\image\InputImageType::$CAPTURE->getName_0())));
        self::$COMPARISON = (new \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType())->jinit_GenericProfileDataWorkerType_1(\org\allbinary\input\media\image\InputImageType::$COMPARISON->getName_0());
        self::$MOTION = (new \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType())->jinit_GenericProfileDataWorkerType_1(\org\allbinary\input\media\image\InputImageType::$MOTION->getName_0());
    }

    public function initFields_GenericProfileDataWorkerType() {
        return $this;
    }
    public function jinit_GenericProfileDataWorkerType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileDataWorkerType();
        $this->setName_1($name);
        self::$hashMap->put_2($this->getName_0(), $this);
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerData::$NAME, $this->name);
        return $node;
    }
    public function toString_0() {
        return ('GenericProfileDataWorkerType: ' . \JR::s($this->getName_0()));
    }
    public static function getInstance_1($node) {
        $name = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node);
        return self::$hashMap->get_1($name);
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::jclinit();

