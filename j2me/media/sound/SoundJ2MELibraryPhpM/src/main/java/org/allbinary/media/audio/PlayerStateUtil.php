<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class PlayerStateUtil extends \java\lang\Object_ {
    public $commonStrings = null;
    public $UNREALIZED = null;
    public $REALIZED = null;
    public $PREFETCHED = null;
    public $STARTED = null;
    public $CLOSED = null;
    public static $jci_PlayerStateUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlayerStateUtil) {
            return;
        }
        self::$jci_PlayerStateUtil = true;
        self::$instance = (new \org\allbinary\media\audio\PlayerStateUtil())->jinit_PlayerStateUtil_0();
    }

    public function initFields_PlayerStateUtil() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->UNREALIZED = 'UNREALIZED';
        $this->REALIZED = 'REALIZED';
        $this->PREFETCHED = 'PREFETCHED';
        $this->STARTED = 'STARTED';
        $this->CLOSED = 'CLOSED';
        return $this;
    }

    public function jinit_PlayerStateUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PlayerStateUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function convert_1($state) {
        if (($state == \javax\microedition\media\Player_jstatics::$UNREALIZED)) {
            return $this->UNREALIZED;
        } else if (($state == \javax\microedition\media\Player_jstatics::$REALIZED)) {
            return $this->REALIZED;
        } else if (($state == \javax\microedition\media\Player_jstatics::$PREFETCHED)) {
            return $this->PREFETCHED;
        } else if (($state == \javax\microedition\media\Player_jstatics::$STARTED)) {
            return $this->STARTED;
        } else if (($state == \javax\microedition\media\Player_jstatics::$CLOSED)) {
            return $this->CLOSED;
        }
        return $this->commonStrings->UNKNOWN;
    }
}

\org\allbinary\media\audio\PlayerStateUtil::jclinit();

