<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property\font;

class FontFamilyView extends \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyView {
    public static $jci_FontFamilyView = false;

    public static function jclinit() {
        if (self::$jci_FontFamilyView) {
            return;
        }
        self::$jci_FontFamilyView = true;
    }

    public function initFields_FontFamilyView() {
        return $this;
    }
    public function jinit_FontFamilyView_0() {
        $this->jinit_CssPropertyView_1((new \org\allbinary\logic\visual\dhtml\style\css\property\CssProperty())->jinit_CssProperty_1(\org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyData::getInstance_0()->VALUE));
        $this->initFields_FontFamilyView();
        return $this;
    }
    public function jinit_FontFamilyView_1($node) {
        $this->jinit_CssPropertyView_1((new \org\allbinary\logic\visual\dhtml\style\css\property\CssProperty())->jinit_CssProperty_1($node));
        $this->initFields_FontFamilyView();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyView::jclinit();

