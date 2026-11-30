<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\renderer;

class AllBinaryRendererBase3 extends \java\lang\Object_ {
    public $list = null;
    public static $jci_AllBinaryRendererBase3 = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryRendererBase3) {
            return;
        }
        self::$jci_AllBinaryRendererBase3 = true;
    }

    public function initFields_AllBinaryRendererBase3() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_AllBinaryRendererBase3_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryRendererBase3();
        return $this;
    }
    public function update_1($gl) {
        while (($this->list->size_0() > 0)) {
            $openGLESImage = $this->list->removeAt_1(0);
            if (($openGLESImage !== null)) {
                $openGLESImage->set_1($gl);
            }
        }
    }
    public function add_1($image) {
        $this->list->add_1($image);
    }
}

\org\allbinary\graphics\opengles\renderer\AllBinaryRendererBase3::jclinit();

