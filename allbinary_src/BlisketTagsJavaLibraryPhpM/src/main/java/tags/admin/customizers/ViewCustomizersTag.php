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
        } catch (\Throwable $jxN67040) {
            $jcN67040 = \JR::caught($jxN67040);
            if (($jcN67040 instanceof \java\lang\Exception)) {
                $e = $jcN67040;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67040;
            }
        }
    }
}

\tags\admin\customizers\ViewCustomizersTag::jclinit();

