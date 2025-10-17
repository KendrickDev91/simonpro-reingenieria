<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "tipo_financiadorinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$tipo_financiador_list = new ctipo_financiador_list();
$Page =& $tipo_financiador_list;

// Page init
$tipo_financiador_list->Page_Init();

// Page main
$tipo_financiador_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($tipo_financiador->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var tipo_financiador_list = new ew_Page("tipo_financiador_list");

// page properties
tipo_financiador_list.PageID = "list"; // page ID
tipo_financiador_list.FormID = "ftipo_financiadorlist"; // form ID
var EW_PAGE_ID = tipo_financiador_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
tipo_financiador_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
tipo_financiador_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
tipo_financiador_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<?php if ($tipo_financiador->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$tipo_financiador_list->lTotalRecs = $tipo_financiador->SelectRecordCount();
	} else {
		if ($rs = $tipo_financiador_list->LoadRecordset())
			$tipo_financiador_list->lTotalRecs = $rs->RecordCount();
	}
	$tipo_financiador_list->lStartRec = 1;
	if ($tipo_financiador_list->lDisplayRecs <= 0 || ($tipo_financiador->Export <> "" && $tipo_financiador->ExportAll)) // Display all records
		$tipo_financiador_list->lDisplayRecs = $tipo_financiador_list->lTotalRecs;
	if (!($tipo_financiador->Export <> "" && $tipo_financiador->ExportAll))
		$tipo_financiador_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $tipo_financiador_list->LoadRecordset($tipo_financiador_list->lStartRec-1, $tipo_financiador_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $tipo_financiador->TableCaption() ?>
<?php if ($tipo_financiador->Export == "" && $tipo_financiador->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($tipo_financiador->Export == "" && $tipo_financiador->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(tipo_financiador_list);" style="text-decoration: none;"><img id="tipo_financiador_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="tipo_financiador_list_SearchPanel">
<form name="ftipo_financiadorlistsrch" id="ftipo_financiadorlistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="tipo_financiador">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($tipo_financiador->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $tipo_financiador_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($tipo_financiador->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($tipo_financiador->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($tipo_financiador->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$tipo_financiador_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="ftipo_financiadorlist" id="ftipo_financiadorlist" class="ewForm" action="" method="post">
<div id="gmp_tipo_financiador" class="ewGridMiddlePanel">
<?php if ($tipo_financiador_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $tipo_financiador->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$tipo_financiador_list->RenderListOptions();

// Render list options (header, left)
$tipo_financiador_list->ListOptions->Render("header", "left");
?>
<?php if ($tipo_financiador->tipo_financiador->Visible) { // tipo_financiador ?>
	<?php if ($tipo_financiador->SortUrl($tipo_financiador->tipo_financiador) == "") { ?>
		<td><?php echo $tipo_financiador->tipo_financiador->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $tipo_financiador->SortUrl($tipo_financiador->tipo_financiador) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $tipo_financiador->tipo_financiador->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($tipo_financiador->tipo_financiador->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($tipo_financiador->tipo_financiador->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($tipo_financiador->controlable->Visible) { // controlable ?>
	<?php if ($tipo_financiador->SortUrl($tipo_financiador->controlable) == "") { ?>
		<td><?php echo $tipo_financiador->controlable->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $tipo_financiador->SortUrl($tipo_financiador->controlable) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $tipo_financiador->controlable->FldCaption() ?></td><td style="width: 10px;"><?php if ($tipo_financiador->controlable->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($tipo_financiador->controlable->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$tipo_financiador_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($tipo_financiador->ExportAll && $tipo_financiador->Export <> "") {
	$tipo_financiador_list->lStopRec = $tipo_financiador_list->lTotalRecs;
} else {
	$tipo_financiador_list->lStopRec = $tipo_financiador_list->lStartRec + $tipo_financiador_list->lDisplayRecs - 1; // Set the last record to display
}
$tipo_financiador_list->lRecCount = $tipo_financiador_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $tipo_financiador_list->lStartRec > 1)
		$rs->Move($tipo_financiador_list->lStartRec - 1);
}

// Initialize aggregate
$tipo_financiador->RowType = EW_ROWTYPE_AGGREGATEINIT;
$tipo_financiador_list->RenderRow();
$tipo_financiador_list->lRowCnt = 0;
while (($tipo_financiador->CurrentAction == "gridadd" || !$rs->EOF) &&
	$tipo_financiador_list->lRecCount < $tipo_financiador_list->lStopRec) {
	$tipo_financiador_list->lRecCount++;
	if (intval($tipo_financiador_list->lRecCount) >= intval($tipo_financiador_list->lStartRec)) {
		$tipo_financiador_list->lRowCnt++;

	// Init row class and style
	$tipo_financiador->CssClass = "";
	$tipo_financiador->CssStyle = "";
	$tipo_financiador->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($tipo_financiador->CurrentAction == "gridadd") {
		$tipo_financiador_list->LoadDefaultValues(); // Load default values
	} else {
		$tipo_financiador_list->LoadRowValues($rs); // Load row values
	}
	$tipo_financiador->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$tipo_financiador_list->RenderRow();

	// Render list options
	$tipo_financiador_list->RenderListOptions();
?>
	<tr<?php echo $tipo_financiador->RowAttributes() ?>>
<?php

// Render list options (body, left)
$tipo_financiador_list->ListOptions->Render("body", "left");
?>
	<?php if ($tipo_financiador->tipo_financiador->Visible) { // tipo_financiador ?>
		<td<?php echo $tipo_financiador->tipo_financiador->CellAttributes() ?>>
<div<?php echo $tipo_financiador->tipo_financiador->ViewAttributes() ?>><?php echo $tipo_financiador->tipo_financiador->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($tipo_financiador->controlable->Visible) { // controlable ?>
		<td<?php echo $tipo_financiador->controlable->CellAttributes() ?>>
<div<?php echo $tipo_financiador->controlable->ViewAttributes() ?>><?php echo $tipo_financiador->controlable->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$tipo_financiador_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($tipo_financiador->CurrentAction <> "gridadd")
		$rs->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($rs)
	$rs->Close();
?>
<?php if ($tipo_financiador->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($tipo_financiador->CurrentAction <> "gridadd" && $tipo_financiador->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($tipo_financiador_list->Pager)) $tipo_financiador_list->Pager = new cPrevNextPager($tipo_financiador_list->lStartRec, $tipo_financiador_list->lDisplayRecs, $tipo_financiador_list->lTotalRecs) ?>
<?php if ($tipo_financiador_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($tipo_financiador_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $tipo_financiador_list->PageUrl() ?>start=<?php echo $tipo_financiador_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($tipo_financiador_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $tipo_financiador_list->PageUrl() ?>start=<?php echo $tipo_financiador_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $tipo_financiador_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($tipo_financiador_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $tipo_financiador_list->PageUrl() ?>start=<?php echo $tipo_financiador_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($tipo_financiador_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $tipo_financiador_list->PageUrl() ?>start=<?php echo $tipo_financiador_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $tipo_financiador_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $tipo_financiador_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $tipo_financiador_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $tipo_financiador_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($tipo_financiador_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($tipo_financiador_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="tipo_financiador">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($tipo_financiador_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($tipo_financiador_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($tipo_financiador_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($tipo_financiador->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($tipo_financiador_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $tipo_financiador_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($tipo_financiador->Export == "" && $tipo_financiador->CurrentAction == "") { ?>
<?php } ?>
<?php if ($tipo_financiador->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$tipo_financiador_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ctipo_financiador_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'tipo_financiador';

	// Page object name
	var $PageObjName = 'tipo_financiador_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) $PageUrl .= "t=" . $tipo_financiador->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) {
			if ($objForm)
				return ($tipo_financiador->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($tipo_financiador->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ctipo_financiador_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (tipo_financiador)
		$GLOBALS["tipo_financiador"] = new ctipo_financiador();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["tipo_financiador"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "tipo_financiadordelete.php";
		$this->MultiUpdateUrl = "tipo_financiadorupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'tipo_financiador', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $tipo_financiador;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$tipo_financiador->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$tipo_financiador->Export = $_POST["exporttype"];
		} else {
			$tipo_financiador->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $tipo_financiador->Export; // Get export parameter, used in header
		$gsExportFile = $tipo_financiador->TableVar; // Get export file, used in header
		if ($tipo_financiador->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($tipo_financiador->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $lDisplayRecs = 20;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $sSrchWhere = ""; // Search WHERE clause
	var $lRecCnt = 0; // Record count
	var $lEditRowCnt;
	var $lRowCnt;
	var $lRowIndex; // Row index
	var $lRecPerRow = 0;
	var $lColCnt = 0;
	var $sDbMasterFilter = ""; // Master filter
	var $sDbDetailFilter = ""; // Detail filter
	var $bMasterRecordExists;	
	var $sMultiSelectKey;
	var $RestoreSearch;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $Security, $tipo_financiador;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up list options
			$this->SetupListOptions();

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$tipo_financiador->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($tipo_financiador->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $tipo_financiador->getRecordsPerPage(); // Restore from Session
		} else {
			$this->lDisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		if ($sSrchAdvanced <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchAdvanced . ")" : $sSrchAdvanced;
		if ($sSrchBasic <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchBasic. ")" : $sSrchBasic;

		// Call Recordset_Searching event
		$tipo_financiador->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$tipo_financiador->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$tipo_financiador->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $tipo_financiador->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$tipo_financiador->setSessionWhere($sFilter);
		$tipo_financiador->CurrentFilter = "";

		// Export data only
		if (in_array($tipo_financiador->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($tipo_financiador->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $tipo_financiador;
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->lDisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->lDisplayRecs = -1;
				} else {
					$this->lDisplayRecs = 20; // Non-numeric, load default
				}
			}
			$tipo_financiador->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $tipo_financiador;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $tipo_financiador->tipo_financiador, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . " LIKE " . ew_QuotedValue("%" . $Keyword . "%", $lFldDataType);
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $tipo_financiador;
		$sSearchStr = "";
		$sSearchKeyword = $tipo_financiador->BasicSearchKeyword;
		$sSearchType = $tipo_financiador->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$tipo_financiador->setSessionBasicSearchKeyword($sSearchKeyword);
			$tipo_financiador->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $tipo_financiador;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$tipo_financiador->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $tipo_financiador;
		$tipo_financiador->setSessionBasicSearchKeyword("");
		$tipo_financiador->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $tipo_financiador;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$tipo_financiador->BasicSearchKeyword = $tipo_financiador->getSessionBasicSearchKeyword();
			$tipo_financiador->BasicSearchType = $tipo_financiador->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $tipo_financiador;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$tipo_financiador->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$tipo_financiador->CurrentOrderType = @$_GET["ordertype"];
			$tipo_financiador->UpdateSort($tipo_financiador->tipo_financiador); // tipo_financiador
			$tipo_financiador->UpdateSort($tipo_financiador->controlable); // controlable
			$tipo_financiador->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $tipo_financiador;
		$sOrderBy = $tipo_financiador->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($tipo_financiador->SqlOrderBy() <> "") {
				$sOrderBy = $tipo_financiador->SqlOrderBy();
				$tipo_financiador->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $tipo_financiador;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$tipo_financiador->setSessionOrderBy($sOrderBy);
				$tipo_financiador->tipo_financiador->setSort("");
				$tipo_financiador->controlable->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $tipo_financiador;

		// "view"
		$this->ListOptions->Add("view");
		$item =& $this->ListOptions->Items["view"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "edit"
		$this->ListOptions->Add("edit");
		$item =& $this->ListOptions->Items["edit"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "delete"
		$this->ListOptions->Add("delete");
		$item =& $this->ListOptions->Items["delete"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($tipo_financiador->Export <> "" ||
			$tipo_financiador->CurrentAction == "gridadd" ||
			$tipo_financiador->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $tipo_financiador;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt =& $this->ListOptions->Items["view"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a href=\"" . $this->ViewUrl . "\">" . $Language->Phrase("ViewLink") . "</a>";

		// "edit"
		$oListOpt =& $this->ListOptions->Items["edit"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->EditUrl . "\">" . $Language->Phrase("EditLink") . "</a>";
		}

		// "delete"
		$oListOpt =& $this->ListOptions->Items["delete"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a" . "" . " href=\"" . $this->DeleteUrl . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $tipo_financiador;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $tipo_financiador;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$tipo_financiador->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$tipo_financiador->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $tipo_financiador->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $tipo_financiador;
		$tipo_financiador->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$tipo_financiador->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $tipo_financiador;

		// Call Recordset Selecting event
		$tipo_financiador->Recordset_Selecting($tipo_financiador->CurrentFilter);

		// Load List page SQL
		$sSql = $tipo_financiador->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$tipo_financiador->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $tipo_financiador;
		$sFilter = $tipo_financiador->KeyFilter();

		// Call Row Selecting event
		$tipo_financiador->Row_Selecting($sFilter);

		// Load SQL based on filter
		$tipo_financiador->CurrentFilter = $sFilter;
		$sSql = $tipo_financiador->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$tipo_financiador->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $tipo_financiador;
		$tipo_financiador->tipo_financiador->setDbValue($rs->fields('tipo_financiador'));
		$tipo_financiador->controlable->setDbValue($rs->fields('controlable'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $tipo_financiador;

		// Initialize URLs
		$this->ViewUrl = $tipo_financiador->ViewUrl();
		$this->EditUrl = $tipo_financiador->EditUrl();
		$this->InlineEditUrl = $tipo_financiador->InlineEditUrl();
		$this->CopyUrl = $tipo_financiador->CopyUrl();
		$this->InlineCopyUrl = $tipo_financiador->InlineCopyUrl();
		$this->DeleteUrl = $tipo_financiador->DeleteUrl();

		// Call Row_Rendering event
		$tipo_financiador->Row_Rendering();

		// Common render codes for all row types
		// tipo_financiador

		$tipo_financiador->tipo_financiador->CellCssStyle = ""; $tipo_financiador->tipo_financiador->CellCssClass = "";
		$tipo_financiador->tipo_financiador->CellAttrs = array(); $tipo_financiador->tipo_financiador->ViewAttrs = array(); $tipo_financiador->tipo_financiador->EditAttrs = array();

		// controlable
		$tipo_financiador->controlable->CellCssStyle = ""; $tipo_financiador->controlable->CellCssClass = "";
		$tipo_financiador->controlable->CellAttrs = array(); $tipo_financiador->controlable->ViewAttrs = array(); $tipo_financiador->controlable->EditAttrs = array();
		if ($tipo_financiador->RowType == EW_ROWTYPE_VIEW) { // View row

			// tipo_financiador
			$tipo_financiador->tipo_financiador->ViewValue = $tipo_financiador->tipo_financiador->CurrentValue;
			$tipo_financiador->tipo_financiador->CssStyle = "";
			$tipo_financiador->tipo_financiador->CssClass = "";
			$tipo_financiador->tipo_financiador->ViewCustomAttributes = "";

			// controlable
			$tipo_financiador->controlable->ViewValue = $tipo_financiador->controlable->CurrentValue;
			$tipo_financiador->controlable->CssStyle = "";
			$tipo_financiador->controlable->CssClass = "";
			$tipo_financiador->controlable->ViewCustomAttributes = "";

			// tipo_financiador
			$tipo_financiador->tipo_financiador->HrefValue = "";
			$tipo_financiador->tipo_financiador->TooltipValue = "";

			// controlable
			$tipo_financiador->controlable->HrefValue = "";
			$tipo_financiador->controlable->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($tipo_financiador->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$tipo_financiador->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $tipo_financiador;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $tipo_financiador->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($tipo_financiador->ExportAll) {
			$this->lDisplayRecs = $this->lTotalRecs;
			$this->lStopRec = $this->lTotalRecs;
		} else { // Export one page only
			$this->SetUpStartRec(); // Set up start record position

			// Set the last record to display
			if ($this->lDisplayRecs < 0) {
				$this->lStopRec = $this->lTotalRecs;
			} else {
				$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
			}
		}
		if ($bSelectLimit)
			$rs = $this->LoadRecordset($this->lStartRec-1, $this->lDisplayRecs);
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($tipo_financiador->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($tipo_financiador, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($tipo_financiador->tipo_financiador);
				$ExportDoc->ExportCaption($tipo_financiador->controlable);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$tipo_financiador->CssClass = "";
				$tipo_financiador->CssStyle = "";
				$tipo_financiador->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($tipo_financiador->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('tipo_financiador', $tipo_financiador->tipo_financiador->ExportValue($tipo_financiador->Export, $tipo_financiador->ExportOriginalValue));
					$XmlDoc->AddField('controlable', $tipo_financiador->controlable->ExportValue($tipo_financiador->Export, $tipo_financiador->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($tipo_financiador->tipo_financiador);
					$ExportDoc->ExportField($tipo_financiador->controlable);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($tipo_financiador->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($tipo_financiador->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($tipo_financiador->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($tipo_financiador->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($tipo_financiador->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example: 
		//$this->ListOptions->Add("new");
		//$this->ListOptions->Items["new"]->OnLeft = TRUE; // Link on left
		//$this->ListOptions->MoveItem("new", 0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
