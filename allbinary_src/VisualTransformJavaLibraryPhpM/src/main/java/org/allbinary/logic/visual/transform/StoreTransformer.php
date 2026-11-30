<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform;

class StoreTransformer extends \org\allbinary\logic\visual\transform\BasicTransformer {
    public static $jci_StoreTransformer = false;

    public static function jclinit() {
        if (self::$jci_StoreTransformer) {
            return;
        }
        self::$jci_StoreTransformer = true;
    }

    public function initFields_StoreTransformer() {
        return $this;
    }
    public function jinit_StoreTransformer_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_BasicTransformer_2($abeClientInformation, $transformInfoInterface);
        $this->initFields_StoreTransformer();
        $this->setURIResolver_1((new \org\allbinary\data\tree\dom\StoreUriResolver())->jinit_StoreUriResolver_2($this->getTransformInfoInterface_0(), $this->getURIResolver_0()));
        return $this;
    }
}

\org\allbinary\logic\visual\transform\StoreTransformer::jclinit();

