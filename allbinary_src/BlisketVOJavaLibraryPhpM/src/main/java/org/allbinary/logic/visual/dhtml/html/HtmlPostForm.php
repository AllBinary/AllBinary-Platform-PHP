<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html;

class HtmlPostForm extends \org\allbinary\logic\visual\dhtml\html\HtmlForm {
    public static $jci_HtmlPostForm = false;

    public static function jclinit() {
        if (self::$jci_HtmlPostForm) {
            return;
        }
        self::$jci_HtmlPostForm = true;
    }

    public function initFields_HtmlPostForm() {
        return $this;
    }
    public function jinit_HtmlPostForm_1($action) {
        $this->jinit_HtmlForm_1($action);
        $this->initFields_HtmlPostForm();
        $this->setPost_0();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\HtmlPostForm::jclinit();

