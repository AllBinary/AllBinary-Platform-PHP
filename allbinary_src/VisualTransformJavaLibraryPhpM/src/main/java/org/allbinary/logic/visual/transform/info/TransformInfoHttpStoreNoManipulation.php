<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoHttpStoreNoManipulation extends \org\allbinary\logic\visual\transform\info\TransformInfoHttpStore {
    public static $jci_TransformInfoHttpStoreNoManipulation = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHttpStoreNoManipulation) {
            return;
        }
        self::$jci_TransformInfoHttpStoreNoManipulation = true;
    }

    public function initFields_TransformInfoHttpStoreNoManipulation() {
        return $this;
    }
    public function jinit_TransformInfoHttpStoreNoManipulation_2($propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfoHttpStore_2($propertiesHashMap, $pageContext);
        $this->initFields_TransformInfoHttpStoreNoManipulation();
        return $this;
    }
    public function setObjectConfigFile_1($value) {
        $this->setObjectConfigFileName_1($value);
        $this->setObjectConfigInterface_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigNoManipulationFactory::getInstance_0()->getInstance_2($this, $this->getObjectConfigFilePath_0()));
    }
    public function setObjectConfig_1($value) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Should not set from config'));
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoHttpStoreNoManipulation::jclinit();

