<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform;

class TransformInfoCustomUriTransformer extends \org\allbinary\logic\visual\transform\BasicTransformer {
    public static $jci_TransformInfoCustomUriTransformer = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoCustomUriTransformer) {
            return;
        }
        self::$jci_TransformInfoCustomUriTransformer = true;
    }

    public function initFields_TransformInfoCustomUriTransformer() {
        return $this;
    }
    public function jinit_TransformInfoCustomUriTransformer_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_BasicTransformer_2($abeClientInformation, $transformInfoInterface);
        $this->initFields_TransformInfoCustomUriTransformer();
        $transformInfoObjectConfigInterface = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory::getInstance_0()->getInstance_2($abeClientInformation, $transformInfoInterface);
        $this->setURIResolver_1((new \org\allbinary\data\tree\dom\CustomUriResolver())->jinit_CustomUriResolver_2($transformInfoObjectConfigInterface->getImportUriPath_0(), $this->getURIResolver_0()));
        return $this;
    }
}

\org\allbinary\logic\visual\transform\TransformInfoCustomUriTransformer::jclinit();

