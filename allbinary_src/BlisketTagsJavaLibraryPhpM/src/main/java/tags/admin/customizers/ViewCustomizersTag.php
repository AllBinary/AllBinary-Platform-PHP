<?php
// Generated Code Do Not Modify
namespace tags\admin\customizers;

class ViewCustomizersTag extends \tags\StoreValidationTransformTag {
    public static $jci_ViewCustomizersTag = false;

    public static function jclinit() {
        if (self::$jci_ViewCustomizersTag) {
            return;
        }
        self::$jci_ViewCustomizersTag = true;
    }

    public function initFields_ViewCustomizersTag() {
        return $this;
    }
    public function jinit_ViewCustomizersTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_ViewCustomizersTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Add Validation Customizers View');
            $this->setObjectFile_1('views.admin.customizers.CustomizersValidationView');
            return parent::doStartTag_0();
        } catch (\Throwable $jxN67021) {
            $jcN67021 = \JR::caught($jxN67021);
            if (($jcN67021 instanceof \java\lang\Exception)) {
                $e = $jcN67021;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67021;
            }
        }
    }
}

\tags\admin\customizers\ViewCustomizersTag::jclinit();

