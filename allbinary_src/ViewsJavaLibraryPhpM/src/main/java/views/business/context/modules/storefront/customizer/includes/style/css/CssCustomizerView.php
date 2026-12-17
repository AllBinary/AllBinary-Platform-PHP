<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\css;

class CssCustomizerView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $styleValidationInterface = null;
    public static $jci_CssCustomizerView = false;

    public static function jclinit() {
        if (self::$jci_CssCustomizerView) {
            return;
        }
        self::$jci_CssCustomizerView = true;
    }

    public function initFields_CssCustomizerView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CssCustomizerView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_CssCustomizerView();
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->styleValidationInterface);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN69942) {
            $jcN69942 = \JR::caught($jxN69942);
            if (($jcN69942 instanceof \java\lang\Exception)) {
                $e = $jcN69942;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69942;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\includes\style\css\CssCustomizerView::jclinit();

