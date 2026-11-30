<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\data;

class TransformDocumentFactory extends \java\lang\Object_ {
    public static $jci_TransformDocumentFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformDocumentFactory) {
            return;
        }
        self::$jci_TransformDocumentFactory = true;
    }

    public function initFields_TransformDocumentFactory() {
        return $this;
    }
    public function jinit_TransformDocumentFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformDocumentFactory();
        return $this;
    }
    public static function getInstance_0() {
        return (new \org\allbinary\logic\visual\transform\data\TransformDocument())->jinit_TransformDocument_0();
    }
}

\org\allbinary\logic\visual\transform\data\TransformDocumentFactory::jclinit();

