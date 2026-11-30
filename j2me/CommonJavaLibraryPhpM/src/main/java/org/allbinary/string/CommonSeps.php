<?php
// Generated Code Do Not Modify
namespace org\allbinary\string;

class CommonSeps extends \java\lang\Object_ {
    public $NEW_LINE = null;
    public $SEMICOLON = null;
    public $EQUALS = null;
    public $SPACE = null;
    public $COMMA = null;
    public $COLON = null;
    public $PERIOD = null;
    public $UNDERSCORE = null;
    public $COLON_SEP = null;
    public $COMMA_SEP = null;
    public $PARENTHESIS_OPEN = null;
    public $PARENTHESIS_CLOSE = null;
    public $BRACE_OPEN = null;
    public $BRACE_CLOSE = null;
    public $BRACKET_OPEN = null;
    public $BRACKET_CLOSE = null;
    public $DASH = null;
    public $PERCENT = null;
    public $AMPERSAND = null;
    public $FORWARD_SLASH = null;
    public $BACK_SLASH = null;
    public $QUESTION = null;
    public $QUOTE = null;
    public $QUOTE_END = null;
    public $COMMENT = null;
    public $INDENT = null;
    public static $jci_CommonSeps = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonSeps) {
            return;
        }
        self::$jci_CommonSeps = true;
        self::$instance = (new \org\allbinary\string\CommonSeps())->jinit_CommonSeps_0();
    }

    public function initFields_CommonSeps() {
        $this->NEW_LINE = "\n";
        $this->SEMICOLON = ';';
        $this->EQUALS = '=';
        $this->SPACE = ' ';
        $this->COMMA = ',';
        $this->COLON = ':';
        $this->PERIOD = '.';
        $this->UNDERSCORE = '_';
        $this->COLON_SEP = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->COLON)->append_1($this->SPACE)->toString_0();
        $this->COMMA_SEP = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->COMMA)->append_1($this->SPACE)->toString_0();
        $this->PARENTHESIS_OPEN = '(';
        $this->PARENTHESIS_CLOSE = ')';
        $this->BRACE_OPEN = '{';
        $this->BRACE_CLOSE = '}';
        $this->BRACKET_OPEN = '[';
        $this->BRACKET_CLOSE = ']';
        $this->DASH = '-';
        $this->PERCENT = '%';
        $this->AMPERSAND = '&';
        $this->FORWARD_SLASH = '/';
        $this->BACK_SLASH = "\\";
        $this->QUESTION = '?';
        $this->QUOTE = "\"";
        $this->QUOTE_END = "\",";
        $this->COMMENT = '//';
        $this->INDENT = '    ';
        return $this;
    }

    public function jinit_CommonSeps_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonSeps();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\string\CommonSeps::jclinit();

