<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class TrackedStrings extends \java\lang\Object_ {
    public $TARGET_PATH_WINDOWS = null;
    public $TARGET_PATH_UNIX = null;
    public $HTML_TEMP = null;
    public $APPLICATION = null;
    public $APP = null;
    public $GIT_COMMAND = null;
    public $CHANGE_DIRECTORY_OPTION = null;
    public $LIST_FILES_COMMAND = null;
    public $ERROR_UNMATCH_OPTION = null;
    public $PATHSPEC_SEPARATOR = null;
    public $SEP_BY_NULL_CHAR_INSTEAD_OF_NEW_LINE = null;
    public static $jci_TrackedStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrackedStrings) {
            return;
        }
        self::$jci_TrackedStrings = true;
        self::$instance = (new \org\allbinary\logic\io\file\directory\TrackedStrings())->jinit_TrackedStrings_0();
    }

    public function initFields_TrackedStrings() {
        $this->TARGET_PATH_WINDOWS = "\\target\\";
        $this->TARGET_PATH_UNIX = '/target/';
        $this->HTML_TEMP = 'HTMLTemp';
        $this->APPLICATION = 'Application';
        $this->APP = "\\app";
        $this->GIT_COMMAND = 'git';
        $this->CHANGE_DIRECTORY_OPTION = '-C';
        $this->LIST_FILES_COMMAND = 'ls-files';
        $this->ERROR_UNMATCH_OPTION = '--error-unmatch';
        $this->PATHSPEC_SEPARATOR = '--';
        $this->SEP_BY_NULL_CHAR_INSTEAD_OF_NEW_LINE = '-z';
        return $this;
    }

    public function jinit_TrackedStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_TrackedStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\io\file\directory\TrackedStrings::jclinit();

