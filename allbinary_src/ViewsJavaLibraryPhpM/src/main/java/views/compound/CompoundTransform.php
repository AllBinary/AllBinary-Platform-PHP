<?php
// Generated Code Do Not Modify
namespace views\compound;

class CompoundTransform extends \org\allbinary\logic\visual\transform\AbTransformer {
    public $logUtil = null;
    public $abeClientInformation = null;
    public static $jci_CompoundTransform = false;

    public static function jclinit() {
        if (self::$jci_CompoundTransform) {
            return;
        }
        self::$jci_CompoundTransform = true;
    }

    public function initFields_CompoundTransform() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_CompoundTransform_1($transformInfoInterface) {
        $this->jinit_AbTransformer_1($transformInfoInterface);
        $this->initFields_CompoundTransform();
        $this->setURIResolver_1((new \org\allbinary\data\tree\dom\StoreUriResolver())->jinit_StoreUriResolver_2($this->getTransformInfoInterface_0(), $this->getURIResolver_0()));
        $objectConfig = (new \views\compound\objectConfig\CompoundContextTransformInfoObjectConfig())->jinit_CompoundContextTransformInfoObjectConfig_3($this->abeClientInformation, $this->getTransformInfoInterface_0(), $this->getTransformInfoInterface_0()->getObjectConfigInterface_0()->toXmlDoc_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(("\nObjectConfig: \n" . \JR::s($objectConfig->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $templateInputStream = $objectConfig->createInputStream_0();
        $this->setInputStream_1($templateInputStream);
        return $this;
    }
}

\views\compound\CompoundTransform::jclinit();

