<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class TransformInfoObjectConfigAndManipulatorFactoryBase extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactoryInterface {
    public $commonStrings = null;
    public static $jci_TransformInfoObjectConfigAndManipulatorFactoryBase = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigAndManipulatorFactoryBase) {
            return;
        }
        self::$jci_TransformInfoObjectConfigAndManipulatorFactoryBase = true;
    }

    public function initFields_TransformInfoObjectConfigAndManipulatorFactoryBase() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_TransformInfoObjectConfigAndManipulatorFactoryBase_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfigAndManipulatorFactoryBase();
        return $this;
    }
    public function getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($abeClientInformation, $transformInfoInterface, $objectConfigFileAbPath) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInstance_2($abeClientInformation, $transformInfoInterface) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInstance_3_AbeClientInformationInterface_TransformInfoInterface_Document($abeClientInformation, $transformInfoInterface, $document) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInstance_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoInterface') && \JR::isA($a3, 'AbPath')) {
            return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoInterface') && \JR::isA($a3, 'Document')) {
            return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_Document($a1, $a2, $a3);
        }
        return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($a1, $a2, $a3);
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactoryBase::jclinit();

