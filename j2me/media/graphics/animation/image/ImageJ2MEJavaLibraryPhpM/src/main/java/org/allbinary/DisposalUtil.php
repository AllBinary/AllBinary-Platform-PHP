<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class DisposalUtil extends \java\lang\Object_ {
    public static $jci_DisposalUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DisposalUtil) {
            return;
        }
        self::$jci_DisposalUtil = true;
        self::$instance = (new \org\allbinary\DisposalUtil())->jinit_DisposalUtil_0();
    }

    public function initFields_DisposalUtil() {
        return $this;
    }

    public function jinit_DisposalUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DisposalUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function disposeImage_1($image) {
    }
    public function disposeResource_1($resource) {
        if ((!$resource->isDisposed_0())) {
            $resource->dispose_0();
        }
    }
}

\org\allbinary\DisposalUtil::jclinit();

