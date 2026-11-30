<?php
// Generated Code Do Not Modify
namespace org\allbinary\gui\swing\workers;

class JListSwingWorker extends \org\allbinary\gui\swing\workers\SwingWorker {
    public $jList = null;
    public $listModel = null;
    public static $jci_JListSwingWorker = false;

    public static function jclinit() {
        if (self::$jci_JListSwingWorker) {
            return;
        }
        self::$jci_JListSwingWorker = true;
    }

    public function initFields_JListSwingWorker() {
        return $this;
    }
    public function jinit_JListSwingWorker_2($jList, $listModel) {
        $this->jinit_SwingWorker_0();
        $this->initFields_JListSwingWorker();
        $this->setJList_1($jList);
        $this->setListModel_1($listModel);
        return $this;
    }
    public function doInBackground_0() {
        return null;
    }
    public function done_0() {
        $this->getJList_0()->setModel_1($this->getListModel_0());
    }
    public function getJList_0() {
        return $this->jList;
    }
    public function setJList_1($jList) {
        $this->jList = $jList;
    }
    public function getListModel_0() {
        return $this->listModel;
    }
    public function setListModel_1($listModel) {
        $this->listModel = $listModel;
    }
}

\org\allbinary\gui\swing\workers\JListSwingWorker::jclinit();

