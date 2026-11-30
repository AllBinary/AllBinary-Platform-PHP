<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class DisposalUtil extends \java\lang\Object_ {
    public $commonStrings = null;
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
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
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
        if (($image === null)) {
            return;
        }
        if ($image->isMutable_0()) {
            $mutableImage = $image;
            $this->disposeResource_1($mutableImage->getImage_0());
        } else {
        }
    }
    public function disposeResource_1($resource) {
        if ((!$resource->isDisposed_0())) {
            \java\lang\System::$out->println_1($this->commonStrings->CLOSE);
            $resource->dispose_0();
        }
    }
}

\org\allbinary\DisposalUtil::jclinit();

