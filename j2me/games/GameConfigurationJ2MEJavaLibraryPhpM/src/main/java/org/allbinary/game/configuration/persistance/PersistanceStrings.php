<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class PersistanceStrings extends \java\lang\Object_ {
    public $SAVING = null;
    public $NUMBER_OF_RECORDS = null;
    public $LOADING_ID = null;
    public $LOAD_ALL = null;
    public $DELETING_WITH_ID = null;
    public $CLOSING_RECORDSTORE = null;
    public $NOT_SAVING = null;
    public $ERROR_LOADING = null;
    public $ERROR_LOADING_ID = null;
    public $ID = null;
    public $GAME_ACTION_INPUT = null;
    public static $jci_PersistanceStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PersistanceStrings) {
            return;
        }
        self::$jci_PersistanceStrings = true;
        self::$instance = (new \org\allbinary\game\configuration\persistance\PersistanceStrings())->jinit_PersistanceStrings_0();
    }

    public function initFields_PersistanceStrings() {
        $this->SAVING = 'Saving: ';
        $this->NUMBER_OF_RECORDS = 'Number of records: ';
        $this->LOADING_ID = 'Loading data with id: ';
        $this->LOAD_ALL = 'loadAll';
        $this->DELETING_WITH_ID = 'Deleting data with id: ';
        $this->CLOSING_RECORDSTORE = 'Closing RecordStore';
        $this->NOT_SAVING = 'Not Saving: ';
        $this->ERROR_LOADING = 'Error Loading gameActionInput: ';
        $this->ERROR_LOADING_ID = 'Error Loading id: ';
        $this->ID = ' id: ';
        $this->GAME_ACTION_INPUT = ' GameActionInput: ';
        return $this;
    }

    public function jinit_PersistanceStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_PersistanceStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\configuration\persistance\PersistanceStrings::jclinit();

