<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LayerCaptionResources extends \java\lang\Object_ {
    public $RESOURCE = null;
    public static $jci_LayerCaptionResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LayerCaptionResources) {
            return;
        }
        self::$jci_LayerCaptionResources = true;
        self::$instance = (new \org\allbinary\game\layer\LayerCaptionResources())->jinit_LayerCaptionResources_0();
    }

    public function initFields_LayerCaptionResources() {
        $this->RESOURCE = '/unit_message_bubbled_box.png';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LayerCaptionResources_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerCaptionResources();
        return $this;
    }
}

\org\allbinary\game\layer\LayerCaptionResources::jclinit();

