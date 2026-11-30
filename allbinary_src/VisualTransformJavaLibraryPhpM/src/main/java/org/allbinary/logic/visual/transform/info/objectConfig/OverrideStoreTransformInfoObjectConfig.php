<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class OverrideStoreTransformInfoObjectConfig extends \org\allbinary\logic\visual\transform\info\objectConfig\GenericStoreTransformInfoObjectConfig {
    public static $jci_OverrideStoreTransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_OverrideStoreTransformInfoObjectConfig) {
            return;
        }
        self::$jci_OverrideStoreTransformInfoObjectConfig = true;
    }

    public function initFields_OverrideStoreTransformInfoObjectConfig() {
        return $this;
    }
    public function jinit_OverrideStoreTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface);
        $this->initFields_OverrideStoreTransformInfoObjectConfig();
        return $this;
    }
    public function jinit_OverrideStoreTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document);
        $this->initFields_OverrideStoreTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function jinit_OverrideStoreTransformInfoObjectConfig_4($abeClientInformation, $transformInfoInterface, $name, $type) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_4($abeClientInformation, $transformInfoInterface, $name, $type);
        $this->initFields_OverrideStoreTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function generate_1($objectConfigDocument) {
        $newObjectConfigDocument = parent::generate_1($objectConfigDocument);
        return $newObjectConfigDocument;
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\OverrideStoreTransformInfoObjectConfig::jclinit();

