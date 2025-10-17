<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "listaactividadinfo.php" ?>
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
$listaactividad_list = new clistaactividad_list();
$Page =& $listaactividad_list;

// Page init
$listaactividad_list->Page_Init();

// Page main
$listaactividad_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($listaactividad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var listaactividad_list = new ew_Page("listaactividad_list");

// page properties
listaactividad_list.PageID = "list"; // page ID
listaactividad_list.FormID = "flistaactividadlist"; // form ID
var EW_PAGE_ID = listaactividad_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
listaactividad_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
listaactividad_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
listaactividad_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($listaactividad->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$listaactividad_list->lTotalRecs = $listaactividad->SelectRecordCount();
	} else {
		if ($rs = $listaactividad_list->LoadRecordset())
			$listaactividad_list->lTotalRecs = $rs->RecordCount();
	}
	$listaactividad_list->lStartRec = 1;
	if ($listaactividad_list->lDisplayRecs <= 0 || ($listaactividad->Export <> "" && $listaactividad->ExportAll)) // Display all records
		$listaactividad_list->lDisplayRecs = $listaactividad_list->lTotalRecs;
	if (!($listaactividad->Export <> "" && $listaactividad->ExportAll))
		$listaactividad_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $listaactividad_list->LoadRecordset($listaactividad_list->lStartRec-1, $listaactividad_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $listaactividad->TableCaption() ?>
<?php if ($listaactividad->Export == "" && $listaactividad->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($listaactividad->Export == "" && $listaactividad->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(listaactividad_list);" style="text-decoration: none;"><img id="listaactividad_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="listaactividad_list_SearchPanel">
<form name="flistaactividadlistsrch" id="flistaactividadlistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="listaactividad">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($listaactividad->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $listaactividad_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($listaactividad->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($listaactividad->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($listaactividad->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$listaactividad_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="flistaactividadlist" id="flistaactividadlist" class="ewForm" action="" method="post">
<div id="gmp_listaactividad" class="ewGridMiddlePanel">
<?php if ($listaactividad_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $listaactividad->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$listaactividad_list->RenderListOptions();

// Render list options (header, left)
$listaactividad_list->ListOptions->Render("header", "left");
?>
<?php if ($listaactividad->lac_cod->Visible) { // lac_cod ?>
	<?php if ($listaactividad->SortUrl($listaactividad->lac_cod) == "") { ?>
		<td><?php echo $listaactividad->lac_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $listaactividad->SortUrl($listaactividad->lac_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $listaactividad->lac_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($listaactividad->lac_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($listaactividad->lac_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($listaactividad->lac_nom->Visible) { // lac_nom ?>
	<?php if ($listaactividad->SortUrl($listaactividad->lac_nom) == "") { ?>
		<td><?php echo $listaactividad->lac_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $listaactividad->SortUrl($listaactividad->lac_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $listaactividad->lac_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($listaactividad->lac_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($listaactividad->lac_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$listaactividad_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($listaactividad->ExportAll && $listaactividad->Export <> "") {
	$listaactividad_list->lStopRec = $listaactividad_list->lTotalRecs;
} else {
	$listaactividad_list->lStopRec = $listaactividad_list->lStartRec + $listaactividad_list->lDisplayRecs - 1; // Set the last record to display
}
$listaactividad_list->lRecCount = $listaactividad_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $listaactividad_list->lStartRec > 1)
		$rs->Move($listaactividad_list->lStartRec - 1);
}

// Initialize aggregate
$listaactividad->RowType = EW_ROWTYPE_AGGREGATEINIT;
$listaactividad_list->RenderRow();
$listaactividad_list->lRowCnt = 0;
while (($listaactividad->CurrentAction == "gridadd" || !$rs->EOF) &&
	$listaactividad_list->lRecCount < $listaactividad_list->lStopRec) {
	$listaactividad_list->lRecCount++;
	if (intval($listaactividad_list->lRecCount) >= intval($listaactividad_list->lStartRec)) {
		$listaactividad_list->lRowCnt++;

	// Init row class and style
	$listaactividad->CssClass = "";
	$listaactividad->CssStyle = "";
	$listaactividad->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($listaactividad->CurrentAction == "gridadd") {
		$listaactividad_list->LoadDefaultValues(); // Load default values
	} else {
		$listaactividad_list->LoadRowValues($rs); // Load row values
	}
	$listaactividad->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$listaactividad_list->RenderRow();

	// Render list options
	$listaactividad_list->RenderListOptions();
?>
	<tr<?php echo $listaactividad->RowAttributes() ?>>
<?php

// Render list options (body, left)
$listaactividad_list->ListOptions->Render("body", "left");
?>
	<?php if ($listaactividad->lac_cod->Visible) { // lac_cod ?>
		<td<?php echo $listaactividad->lac_cod->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_cod->ViewAttributes() ?>><?php echo $listaactividad->lac_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($listaactividad->lac_nom->Visible) { // lac_nom ?>
		<td<?php echo $listaactividad->lac_nom->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_nom->ViewAttributes() ?>><?php echo $listaactividad->lac_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$listaactividad_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($listaactividad->CurrentAction <> "gridadd")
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
<?php if ($listaactividad->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($listaactividad->CurrentAction <> "gridadd" && $listaactividad->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($listaactividad_list->Pager)) $listaactividad_list->Pager = new cPrevNextPager($listaactividad_list->lStartRec, $listaactividad_list->lDisplayRecs, $listaactividad_list->lTotalRecs) ?>
<?php if ($listaactividad_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($listaactividad_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $listaactividad_list->PageUrl() ?>start=<?php echo $listaactividad_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($listaactividad_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $listaactividad_list->PageUrl() ?>start=<?php echo $listaactividad_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $listaactividad_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($listaactividad_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $listaactividad_list->PageUrl() ?>start=<?php echo $listaactividad_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($listaactividad_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $listaactividad_list->PageUrl() ?>start=<?php echo $listaactividad_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $listaactividad_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $listaactividad_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $listaactividad_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $listaactividad_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($listaactividad_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($listaactividad_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="listaactividad">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($listaactividad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($listaactividad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($listaactividad_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($listaactividad->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($listaactividad_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $listaactividad_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($listaactividad->Export == "" && $listaactividad->CurrentAction == "") { ?>
<?php } ?>
<?php if ($listaactividad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$listaactividad_list->Page_Terminate();
?>
<?php

//
// Page class
//
class clistaactividad_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'listaactividad';

	// Page object name
	var $PageObjName = 'listaactividad_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $listaactividad;
		if ($listaactividad->UseTokenInUrl) $PageUrl .= "t=" . $listaactividad->TableVar . "&"; // Add page token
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
		global $objForm, $listaactividad;
		if ($listaactividad->UseTokenInUrl) {
			if ($objForm)
				return ($listaactividad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($listaactividad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function clistaactividad_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (listaactividad)
		$GLOBALS["listaactividad"] = new clistaactividad();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["listaactividad"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "listaactividaddelete.php";
		$this->MultiUpdateUrl = "listaactividadupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'listaactividad', TRUE);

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
		global $listaactividad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$listaactividad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$listaactividad->Export = $_POST["exporttype"];
		} else {
			$listaactividad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $listaactividad->Export; // Get export parameter, used in header
		$gsExportFile = $listaactividad->TableVar; // Get export file, used in header
		if ($listaactividad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($listaactividad->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $listaactividad;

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
			$listaactividad->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($listaactividad->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $listaactividad->getRecordsPerPage(); // Restore from Session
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
		$listaactividad->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$listaactividad->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$listaactividad->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $listaactividad->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$listaactividad->setSessionWhere($sFilter);
		$listaactividad->CurrentFilter = "";

		// Export data only
		if (in_array($listaactividad->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($listaactividad->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $listaactividad;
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
			$listaactividad->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$listaactividad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $listaactividad;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $listaactividad->lac_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $listaactividad->lac_des, $Keyword);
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
		global $Security, $listaactividad;
		$sSearchStr = "";
		$sSearchKeyword = $listaactividad->BasicSearchKeyword;
		$sSearchType = $listaactividad->BasicSearchType;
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
			$listaactividad->setSessionBasicSearchKeyword($sSearchKeyword);
			$listaactividad->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $listaactividad;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$listaactividad->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $listaactividad;
		$listaactividad->setSessionBasicSearchKeyword("");
		$listaactividad->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $listaactividad;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$listaactividad->BasicSearchKeyword = $listaactividad->getSessionBasicSearchKeyword();
			$listaactividad->BasicSearchType = $listaactividad->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $listaactividad;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$listaactividad->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$listaactividad->CurrentOrderType = @$_GET["ordertype"];
			$listaactividad->UpdateSort($listaactividad->lac_cod); // lac_cod
			$listaactividad->UpdateSort($listaactividad->lac_nom); // lac_nom
			$listaactividad->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $listaactividad;
		$sOrderBy = $listaactividad->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($listaactividad->SqlOrderBy() <> "") {
				$sOrderBy = $listaactividad->SqlOrderBy();
				$listaactividad->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $listaactividad;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$listaactividad->setSessionOrderBy($sOrderBy);
				$listaactividad->lac_cod->setSort("");
				$listaactividad->lac_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$listaactividad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $listaactividad;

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

		// "copy"
		$this->ListOptions->Add("copy");
		$item =& $this->ListOptions->Items["copy"];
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
		if ($listaactividad->Export <> "" ||
			$listaactividad->CurrentAction == "gridadd" ||
			$listaactividad->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $listaactividad;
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

		// "copy"
		$oListOpt =& $this->ListOptions->Items["copy"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->CopyUrl . "\">" . $Language->Phrase("CopyLink") . "</a>";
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
		global $Security, $Language, $listaactividad;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $listaactividad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$listaactividad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$listaactividad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $listaactividad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$listaactividad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$listaactividad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$listaactividad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $listaactividad;
		$listaactividad->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$listaactividad->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $listaactividad;

		// Call Recordset Selecting event
		$listaactividad->Recordset_Selecting($listaactividad->CurrentFilter);

		// Load List page SQL
		$sSql = $listaactividad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$listaactividad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $listaactividad;
		$sFilter = $listaactividad->KeyFilter();

		// Call Row Selecting event
		$listaactividad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$listaactividad->CurrentFilter = $sFilter;
		$sSql = $listaactividad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$listaactividad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $listaactividad;
		$listaactividad->lac_cod->setDbValue($rs->fields('lac_cod'));
		$listaactividad->lac_nom->setDbValue($rs->fields('lac_nom'));
		$listaactividad->lac_des->setDbValue($rs->fields('lac_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $listaactividad;

		// Initialize URLs
		$this->ViewUrl = $listaactividad->ViewUrl();
		$this->EditUrl = $listaactividad->EditUrl();
		$this->InlineEditUrl = $listaactividad->InlineEditUrl();
		$this->CopyUrl = $listaactividad->CopyUrl();
		$this->InlineCopyUrl = $listaactividad->InlineCopyUrl();
		$this->DeleteUrl = $listaactividad->DeleteUrl();

		// Call Row_Rendering event
		$listaactividad->Row_Rendering();

		// Common render codes for all row types
		// lac_cod

		$listaactividad->lac_cod->CellCssStyle = ""; $listaactividad->lac_cod->CellCssClass = "";
		$listaactividad->lac_cod->CellAttrs = array(); $listaactividad->lac_cod->ViewAttrs = array(); $listaactividad->lac_cod->EditAttrs = array();

		// lac_nom
		$listaactividad->lac_nom->CellCssStyle = ""; $listaactividad->lac_nom->CellCssClass = "";
		$listaactividad->lac_nom->CellAttrs = array(); $listaactividad->lac_nom->ViewAttrs = array(); $listaactividad->lac_nom->EditAttrs = array();
		if ($listaactividad->RowType == EW_ROWTYPE_VIEW) { // View row

			// lac_cod
			$listaactividad->lac_cod->ViewValue = $listaactividad->lac_cod->CurrentValue;
			$listaactividad->lac_cod->CssStyle = "";
			$listaactividad->lac_cod->CssClass = "";
			$listaactividad->lac_cod->ViewCustomAttributes = "";

			// lac_nom
			$listaactividad->lac_nom->ViewValue = $listaactividad->lac_nom->CurrentValue;
			$listaactividad->lac_nom->CssStyle = "";
			$listaactividad->lac_nom->CssClass = "";
			$listaactividad->lac_nom->ViewCustomAttributes = "";

			// lac_cod
			$listaactividad->lac_cod->HrefValue = "";
			$listaactividad->lac_cod->TooltipValue = "";

			// lac_nom
			$listaactividad->lac_nom->HrefValue = "";
			$listaactividad->lac_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($listaactividad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$listaactividad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $listaactividad;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $listaactividad->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($listaactividad->ExportAll) {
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
		if ($listaactividad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($listaactividad, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($listaactividad->lac_cod);
				$ExportDoc->ExportCaption($listaactividad->lac_nom);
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
				$listaactividad->CssClass = "";
				$listaactividad->CssStyle = "";
				$listaactividad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($listaactividad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('lac_cod', $listaactividad->lac_cod->ExportValue($listaactividad->Export, $listaactividad->ExportOriginalValue));
					$XmlDoc->AddField('lac_nom', $listaactividad->lac_nom->ExportValue($listaactividad->Export, $listaactividad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($listaactividad->lac_cod);
					$ExportDoc->ExportField($listaactividad->lac_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($listaactividad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($listaactividad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($listaactividad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($listaactividad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($listaactividad->ExportReturnUrl());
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
