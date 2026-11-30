<?php
// Generated Code Do Not Modify
namespace tags\admin;

class WorkFlowsTag extends \tags\StoreValidationTransformTag {
    public static $jci_WorkFlowsTag = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowsTag) {
            return;
        }
        self::$jci_WorkFlowsTag = true;
    }

    public function initFields_WorkFlowsTag() {
        return $this;
    }
    public function jinit_WorkFlowsTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_WorkFlowsTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$NEW) == 0)) {
                    $this->setName_1('New WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.NewView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Add Validation WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.AddValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Validation WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.WorkflowsValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$EDIT) == 0)) {
                    $this->setName_1('Validation WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.EditValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Update Validation WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.UpdateValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    $this->setName_1('Delete Validation WorkFlow View');
                    $this->setObjectFile_1('views.admin.workflow.DeleteValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67374) {
            $jcN67374 = \JR::caught($jxN67374);
            if (($jcN67374 instanceof \java\lang\Exception)) {
                $e = $jcN67374;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67374;
            }
        }
    }
}

\tags\admin\WorkFlowsTag::jclinit();

