<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\data;

class TransformStoreDocumentFactory extends \java\lang\Object_ {
    public static $jci_TransformStoreDocumentFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformStoreDocumentFactory) {
            return;
        }
        self::$jci_TransformStoreDocumentFactory = true;
    }

    public function initFields_TransformStoreDocumentFactory() {
        return $this;
    }
    public function jinit_TransformStoreDocumentFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformStoreDocumentFactory();
        return $this;
    }
    public static function getInstance_2($pageContext, $weblisketSession) {
        return (new \org\allbinary\logic\visual\transform\data\TransformStoreDocument())->jinit_TransformStoreDocument_2($pageContext, $weblisketSession);
    }
    public static function getInstance_1($searchRequest) {
        return (new \org\allbinary\logic\visual\transform\data\TransformStoreDocument())->jinit_TransformStoreDocument_1($searchRequest);
    }
}

\org\allbinary\logic\visual\transform\data\TransformStoreDocumentFactory::jclinit();

