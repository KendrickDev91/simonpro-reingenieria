<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "paisinfo.php" ?>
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
$pais_list = new cpais_list();
$Page =& $pais_list;

// Page init
$pais_list->Page_Init();

// Page main
$pais_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($pais->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var pais_list = new ew_Page("pais_list");

// page properties
pais_list.PageID = "list"; // page ID
pais_list.FormID = "fpaislist"; // form ID
var EW_PAGE_ID = pais_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
pais_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
pais_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
pais_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($pais->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$pais_list->lTotalRecs = $pais->SelectRecordCount();
	} else {
		if ($rs = $pais_list->LoadRecordset())
			$pais_list->lTotalRecs = $rs->RecordCount();
	}
	$pais_list->lStartRec = 1;
	if ($pais_list->lDisplayRecs <= 0 || ($pais->Export <> "" && $pais->ExportAll)) // Display all records
		$pais_list->lDisplayRecs = $pais_list->lTotalRecs;
	if (!($pais->Export <> "" && $pais->ExportAll))
		$pais_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $pais_list->LoadRecordset($pais_list->lStartRec-1, $pais_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $pais->TableCaption() ?>
<?php if ($pais->Export == "" && $pais->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $pais_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($pais->Export == "" && $pais->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(pais_list);" style="text-decoration: none;"><img id="pais_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="pais_list_SearchPanel">
<form name="fpaislistsrch" id="fpaislistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="pais">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($pais->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $pais_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($pais->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($pais->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($pais->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$pais_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fpaislist" id="fpaislist" class="ewForm" action="" method="post">
<div id="gmp_pais" class="ewGridMiddlePanel">
<?php if ($pais_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $pais->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$pais_list->RenderListOptions();

// Render list options (header, left)
$pais_list->ListOptions->Render("header", "left");
?>
<?php if ($pais->pai_cod->Visible) { // pai_cod ?>
	<?php if ($pais->SortUrl($pais->pai_cod) == "") { ?>
		<td><?php echo $pais->pai_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $pais->SortUrl($pais->pai_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $pais->pai_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($pais->pai_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($pais->pai_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($pais->pai_nom->Visible) { // pai_nom ?>
	<?php if ($pais->SortUrl($pais->pai_nom) == "") { ?>
		<td><?php echo $pais->pai_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $pais->SortUrl($pais->pai_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $pais->pai_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($pais->pai_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($pais->pai_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($pais->pai_abr->Visible) { // pai_abr ?>
	<?php if ($pais->SortUrl($pais->pai_abr) == "") { ?>
		<td><?php echo $pais->pai_abr->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $pais->SortUrl($pais->pai_abr) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $pais->pai_abr->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($pais->pai_abr->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($pais->pai_abr->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$pais_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($pais->ExportAll && $pais->Export <> "") {
	$pais_list->lStopRec = $pais_list->lTotalRecs;
} else {
	$pais_list->lStopRec = $pais_list->lStartRec + $pais_list->lDisplayRecs - 1; // Set the last record to display
}
$pais_list->lRecCount = $pais_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $pais_list->lStartRec > 1)
		$rs->Move($pais_list->lStartRec - 1);
}

// Initialize aggregate
$pais->RowType = EW_ROWTYPE_AGGREGATEINIT;
$pais_list->RenderRow();
$pais_list->lRowCnt = 0;
while (($pais->CurrentAction == "gridadd" || !$rs->EOF) &&
	$pais_list->lRecCount < $pais_list->lStopRec) {
	$pais_list->lRecCount++;
	if (intval($pais_list->lRecCount) >= intval($pais_list->lStartRec)) {
		$pais_list->lRowCnt++;

	// Init row class and style
	$pais->CssClass = "";
	$pais->CssStyle = "";
	$pais->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($pais->CurrentAction == "gridadd") {
		$pais_list->LoadDefaultValues(); // Load default values
	} else {
		$pais_list->LoadRowValues($rs); // Load row values
	}
	$pais->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$pais_list->RenderRow();

	// Render list options
	$pais_list->RenderListOptions();
?>
	<tr<?php echo $pais->RowAttributes() ?>>
<?php

// Render list options (body, left)
$pais_list->ListOptions->Render("body", "left");
?>
	<?php if ($pais->pai_cod->Visible) { // pai_cod ?>
		<td<?php echo $pais->pai_cod->CellAttributes() ?>>
<div<?php echo $pais->pai_cod->ViewAttributes() ?>><?php echo $pais->pai_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($pais->pai_nom->Visible) { // pai_nom ?>
		<td<?php echo $pais->pai_nom->CellAttributes() ?>>
<div<?php echo $pais->pai_nom->ViewAttributes() ?>><?php echo $pais->pai_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($pais->pai_abr->Visible) { // pai_abr ?>
		<td<?php echo $pais->pai_abr->CellAttributes() ?>>
<div<?php echo $pais->pai_abr->ViewAttributes() ?>><?php echo $pais->pai_abr->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$pais_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($pais->CurrentAction <> "gridadd")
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
<?php if ($pais->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($pais->CurrentAction <> "gridadd" && $pais->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($pais_list->Pager)) $pais_list->Pager = new cPrevNextPager($pais_list->lStartRec, $pais_list->lDisplayRecs, $pais_list->lTotalRecs) ?>
<?php if ($pais_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($pais_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $pais_list->PageUrl() ?>start=<?php echo $pais_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($pais_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $pais_list->PageUrl() ?>start=<?php echo $pais_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $pais_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($pais_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $pais_list->PageUrl() ?>start=<?php echo $pais_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($pais_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $pais_list->PageUrl() ?>start=<?php echo $pais_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $pais_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $pais_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $pais_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $pais_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($pais_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($pais_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="pais">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($pais_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($pais_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($pais_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($pais->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($pais_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $pais_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($pais->Export == "" && $pais->CurrentAction == "") { ?>
<?php } ?>
<?php if ($pais->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$pais_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cpais_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'pais';

	// Page object name
	var $PageObjName = 'pais_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $pais;
		if ($pais->UseTokenInUrl) $PageUrl .= "t=" . $pais->TableVar . "&"; // Add page token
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
		global $objForm, $pais;
		if ($pais->UseTokenInUrl) {
			if ($objForm)
				return ($pais->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($pais->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cpais_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (pais)
		$GLOBALS["pais"] = new cpais();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["pais"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "paisdelete.php";
		$this->MultiUpdateUrl = "paisupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'pais', TRUE);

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
		global $pais;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$pais->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$pais->Export = $_POST["exporttype"];
		} else {
			$pais->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $pais->Export; // Get export parameter, used in header
		$gsExportFile = $pais->TableVar; // Get export file, used in header
		if ($pais->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($pais->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $pais;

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
			$pais->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($pais->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $pais->getRecordsPerPage(); // Restore from Session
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
		$pais->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$pais->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$pais->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $pais->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$pais->setSessionWhere($sFilter);
		$pais->CurrentFilter = "";

		// Export data only
		if (in_array($pais->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($pais->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $pais;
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
			$pais->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$pais->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $pais;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $pais->pai_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $pais->pai_abr, $Keyword);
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
		global $Security, $pais;
		$sSearchStr = "";
		$sSearchKeyword = $pais->BasicSearchKeyword;
		$sSearchType = $pais->BasicSearchType;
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
			$pais->setSessionBasicSearchKeyword($sSearchKeyword);
			$pais->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $pais;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$pais->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $pais;
		$pais->setSessionBasicSearchKeyword("");
		$pais->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $pais;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$pais->BasicSearchKeyword = $pais->getSessionBasicSearchKeyword();
			$pais->BasicSearchType = $pais->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $pais;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$pais->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$pais->CurrentOrderType = @$_GET["ordertype"];
			$pais->UpdateSort($pais->pai_cod); // pai_cod
			$pais->UpdateSort($pais->pai_nom); // pai_nom
			$pais->UpdateSort($pais->pai_abr); // pai_abr
			$pais->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $pais;
		$sOrderBy = $pais->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($pais->SqlOrderBy() <> "") {
				$sOrderBy = $pais->SqlOrderBy();
				$pais->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $pais;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$pais->setSessionOrderBy($sOrderBy);
				$pais->pai_cod->setSort("");
				$pais->pai_nom->setSort("");
				$pais->pai_abr->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$pais->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $pais;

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
		if ($pais->Export <> "" ||
			$pais->CurrentAction == "gridadd" ||
			$pais->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $pais;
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
		global $Security, $Language, $pais;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $pais;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$pais->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$pais->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $pais->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$pais->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$pais->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$pais->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $pais;
		$pais->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$pais->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $pais;

		// Call Recordset Selecting event
		$pais->Recordset_Selecting($pais->CurrentFilter);

		// Load List page SQL
		$sSql = $pais->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$pais->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $pais;
		$sFilter = $pais->KeyFilter();

		// Call Row Selecting event
		$pais->Row_Selecting($sFilter);

		// Load SQL based on filter
		$pais->CurrentFilter = $sFilter;
		$sSql = $pais->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$pais->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $pais;
		$pais->pai_cod->setDbValue($rs->fields('pai_cod'));
		$pais->pai_nom->setDbValue($rs->fields('pai_nom'));
		$pais->pai_abr->setDbValue($rs->fields('pai_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $pais;

		// Initialize URLs
		$this->ViewUrl = $pais->ViewUrl();
		$this->EditUrl = $pais->EditUrl();
		$this->InlineEditUrl = $pais->InlineEditUrl();
		$this->CopyUrl = $pais->CopyUrl();
		$this->InlineCopyUrl = $pais->InlineCopyUrl();
		$this->DeleteUrl = $pais->DeleteUrl();

		// Call Row_Rendering event
		$pais->Row_Rendering();

		// Common render codes for all row types
		// pai_cod

		$pais->pai_cod->CellCssStyle = ""; $pais->pai_cod->CellCssClass = "";
		$pais->pai_cod->CellAttrs = array(); $pais->pai_cod->ViewAttrs = array(); $pais->pai_cod->EditAttrs = array();

		// pai_nom
		$pais->pai_nom->CellCssStyle = ""; $pais->pai_nom->CellCssClass = "";
		$pais->pai_nom->CellAttrs = array(); $pais->pai_nom->ViewAttrs = array(); $pais->pai_nom->EditAttrs = array();

		// pai_abr
		$pais->pai_abr->CellCssStyle = ""; $pais->pai_abr->CellCssClass = "";
		$pais->pai_abr->CellAttrs = array(); $pais->pai_abr->ViewAttrs = array(); $pais->pai_abr->EditAttrs = array();
		if ($pais->RowType == EW_ROWTYPE_VIEW) { // View row

			// pai_cod
			$pais->pai_cod->ViewValue = $pais->pai_cod->CurrentValue;
			$pais->pai_cod->CssStyle = "";
			$pais->pai_cod->CssClass = "";
			$pais->pai_cod->ViewCustomAttributes = "";

			// pai_nom
			$pais->pai_nom->ViewValue = $pais->pai_nom->CurrentValue;
			$pais->pai_nom->CssStyle = "";
			$pais->pai_nom->CssClass = "";
			$pais->pai_nom->ViewCustomAttributes = "";

			// pai_abr
			$pais->pai_abr->ViewValue = $pais->pai_abr->CurrentValue;
			$pais->pai_abr->CssStyle = "";
			$pais->pai_abr->CssClass = "";
			$pais->pai_abr->ViewCustomAttributes = "";

			// pai_cod
			$pais->pai_cod->HrefValue = "";
			$pais->pai_cod->TooltipValue = "";

			// pai_nom
			$pais->pai_nom->HrefValue = "";
			$pais->pai_nom->TooltipValue = "";

			// pai_abr
			$pais->pai_abr->HrefValue = "";
			$pais->pai_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($pais->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$pais->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $pais;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $pais->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($pais->ExportAll) {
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
		if ($pais->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($pais, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($pais->pai_cod);
				$ExportDoc->ExportCaption($pais->pai_nom);
				$ExportDoc->ExportCaption($pais->pai_abr);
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
				$pais->CssClass = "";
				$pais->CssStyle = "";
				$pais->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($pais->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pai_cod', $pais->pai_cod->ExportValue($pais->Export, $pais->ExportOriginalValue));
					$XmlDoc->AddField('pai_nom', $pais->pai_nom->ExportValue($pais->Export, $pais->ExportOriginalValue));
					$XmlDoc->AddField('pai_abr', $pais->pai_abr->ExportValue($pais->Export, $pais->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($pais->pai_cod);
					$ExportDoc->ExportField($pais->pai_nom);
					$ExportDoc->ExportField($pais->pai_abr);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($pais->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($pais->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($pais->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($pais->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($pais->ExportReturnUrl());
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
