<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "cadenainfo.php" ?>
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
$cadena_list = new ccadena_list();
$Page =& $cadena_list;

// Page init
$cadena_list->Page_Init();

// Page main
$cadena_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($cadena->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var cadena_list = new ew_Page("cadena_list");

// page properties
cadena_list.PageID = "list"; // page ID
cadena_list.FormID = "fcadenalist"; // form ID
var EW_PAGE_ID = cadena_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
cadena_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
cadena_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
cadena_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($cadena->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$cadena_list->lTotalRecs = $cadena->SelectRecordCount();
	} else {
		if ($rs = $cadena_list->LoadRecordset())
			$cadena_list->lTotalRecs = $rs->RecordCount();
	}
	$cadena_list->lStartRec = 1;
	if ($cadena_list->lDisplayRecs <= 0 || ($cadena->Export <> "" && $cadena->ExportAll)) // Display all records
		$cadena_list->lDisplayRecs = $cadena_list->lTotalRecs;
	if (!($cadena->Export <> "" && $cadena->ExportAll))
		$cadena_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $cadena_list->LoadRecordset($cadena_list->lStartRec-1, $cadena_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $cadena->TableCaption() ?>
<?php if ($cadena->Export == "" && $cadena->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $cadena_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($cadena->Export == "" && $cadena->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(cadena_list);" style="text-decoration: none;"><img id="cadena_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="cadena_list_SearchPanel">
<form name="fcadenalistsrch" id="fcadenalistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="cadena">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($cadena->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $cadena_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($cadena->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($cadena->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($cadena->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$cadena_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fcadenalist" id="fcadenalist" class="ewForm" action="" method="post">
<div id="gmp_cadena" class="ewGridMiddlePanel">
<?php if ($cadena_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $cadena->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$cadena_list->RenderListOptions();

// Render list options (header, left)
$cadena_list->ListOptions->Render("header", "left");
?>
<?php if ($cadena->cad_cod->Visible) { // cad_cod ?>
	<?php if ($cadena->SortUrl($cadena->cad_cod) == "") { ?>
		<td><?php echo $cadena->cad_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $cadena->SortUrl($cadena->cad_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $cadena->cad_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($cadena->cad_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($cadena->cad_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($cadena->cd_pgr_cod->Visible) { // cd_pgr_cod ?>
	<?php if ($cadena->SortUrl($cadena->cd_pgr_cod) == "") { ?>
		<td><?php echo $cadena->cd_pgr_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $cadena->SortUrl($cadena->cd_pgr_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $cadena->cd_pgr_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($cadena->cd_pgr_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($cadena->cd_pgr_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($cadena->cad_nom->Visible) { // cad_nom ?>
	<?php if ($cadena->SortUrl($cadena->cad_nom) == "") { ?>
		<td><?php echo $cadena->cad_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $cadena->SortUrl($cadena->cad_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $cadena->cad_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($cadena->cad_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($cadena->cad_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$cadena_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($cadena->ExportAll && $cadena->Export <> "") {
	$cadena_list->lStopRec = $cadena_list->lTotalRecs;
} else {
	$cadena_list->lStopRec = $cadena_list->lStartRec + $cadena_list->lDisplayRecs - 1; // Set the last record to display
}
$cadena_list->lRecCount = $cadena_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $cadena_list->lStartRec > 1)
		$rs->Move($cadena_list->lStartRec - 1);
}

// Initialize aggregate
$cadena->RowType = EW_ROWTYPE_AGGREGATEINIT;
$cadena_list->RenderRow();
$cadena_list->lRowCnt = 0;
while (($cadena->CurrentAction == "gridadd" || !$rs->EOF) &&
	$cadena_list->lRecCount < $cadena_list->lStopRec) {
	$cadena_list->lRecCount++;
	if (intval($cadena_list->lRecCount) >= intval($cadena_list->lStartRec)) {
		$cadena_list->lRowCnt++;

	// Init row class and style
	$cadena->CssClass = "";
	$cadena->CssStyle = "";
	$cadena->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($cadena->CurrentAction == "gridadd") {
		$cadena_list->LoadDefaultValues(); // Load default values
	} else {
		$cadena_list->LoadRowValues($rs); // Load row values
	}
	$cadena->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$cadena_list->RenderRow();

	// Render list options
	$cadena_list->RenderListOptions();
?>
	<tr<?php echo $cadena->RowAttributes() ?>>
<?php

// Render list options (body, left)
$cadena_list->ListOptions->Render("body", "left");
?>
	<?php if ($cadena->cad_cod->Visible) { // cad_cod ?>
		<td<?php echo $cadena->cad_cod->CellAttributes() ?>>
<div<?php echo $cadena->cad_cod->ViewAttributes() ?>><?php echo $cadena->cad_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($cadena->cd_pgr_cod->Visible) { // cd_pgr_cod ?>
		<td<?php echo $cadena->cd_pgr_cod->CellAttributes() ?>>
<div<?php echo $cadena->cd_pgr_cod->ViewAttributes() ?>><?php echo $cadena->cd_pgr_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($cadena->cad_nom->Visible) { // cad_nom ?>
		<td<?php echo $cadena->cad_nom->CellAttributes() ?>>
<div<?php echo $cadena->cad_nom->ViewAttributes() ?>><?php echo $cadena->cad_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$cadena_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($cadena->CurrentAction <> "gridadd")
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
<?php if ($cadena->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($cadena->CurrentAction <> "gridadd" && $cadena->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($cadena_list->Pager)) $cadena_list->Pager = new cPrevNextPager($cadena_list->lStartRec, $cadena_list->lDisplayRecs, $cadena_list->lTotalRecs) ?>
<?php if ($cadena_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($cadena_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $cadena_list->PageUrl() ?>start=<?php echo $cadena_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($cadena_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $cadena_list->PageUrl() ?>start=<?php echo $cadena_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $cadena_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($cadena_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $cadena_list->PageUrl() ?>start=<?php echo $cadena_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($cadena_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $cadena_list->PageUrl() ?>start=<?php echo $cadena_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $cadena_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $cadena_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $cadena_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $cadena_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($cadena_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($cadena_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="cadena">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($cadena_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($cadena_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($cadena_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($cadena->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($cadena_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $cadena_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($cadena->Export == "" && $cadena->CurrentAction == "") { ?>
<?php } ?>
<?php if ($cadena->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$cadena_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ccadena_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'cadena';

	// Page object name
	var $PageObjName = 'cadena_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $cadena;
		if ($cadena->UseTokenInUrl) $PageUrl .= "t=" . $cadena->TableVar . "&"; // Add page token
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
		global $objForm, $cadena;
		if ($cadena->UseTokenInUrl) {
			if ($objForm)
				return ($cadena->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($cadena->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccadena_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (cadena)
		$GLOBALS["cadena"] = new ccadena();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["cadena"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "cadenadelete.php";
		$this->MultiUpdateUrl = "cadenaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'cadena', TRUE);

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
		global $cadena;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$cadena->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$cadena->Export = $_POST["exporttype"];
		} else {
			$cadena->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $cadena->Export; // Get export parameter, used in header
		$gsExportFile = $cadena->TableVar; // Get export file, used in header
		if ($cadena->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($cadena->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $cadena;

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
			$cadena->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($cadena->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $cadena->getRecordsPerPage(); // Restore from Session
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
		$cadena->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$cadena->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$cadena->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $cadena->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$cadena->setSessionWhere($sFilter);
		$cadena->CurrentFilter = "";

		// Export data only
		if (in_array($cadena->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($cadena->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $cadena;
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
			$cadena->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$cadena->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $cadena;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $cadena->cad_nom, $Keyword);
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
		global $Security, $cadena;
		$sSearchStr = "";
		$sSearchKeyword = $cadena->BasicSearchKeyword;
		$sSearchType = $cadena->BasicSearchType;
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
			$cadena->setSessionBasicSearchKeyword($sSearchKeyword);
			$cadena->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $cadena;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$cadena->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $cadena;
		$cadena->setSessionBasicSearchKeyword("");
		$cadena->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $cadena;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$cadena->BasicSearchKeyword = $cadena->getSessionBasicSearchKeyword();
			$cadena->BasicSearchType = $cadena->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $cadena;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$cadena->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$cadena->CurrentOrderType = @$_GET["ordertype"];
			$cadena->UpdateSort($cadena->cad_cod); // cad_cod
			$cadena->UpdateSort($cadena->cd_pgr_cod); // cd_pgr_cod
			$cadena->UpdateSort($cadena->cad_nom); // cad_nom
			$cadena->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $cadena;
		$sOrderBy = $cadena->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($cadena->SqlOrderBy() <> "") {
				$sOrderBy = $cadena->SqlOrderBy();
				$cadena->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $cadena;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$cadena->setSessionOrderBy($sOrderBy);
				$cadena->cad_cod->setSort("");
				$cadena->cd_pgr_cod->setSort("");
				$cadena->cad_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$cadena->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $cadena;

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
		if ($cadena->Export <> "" ||
			$cadena->CurrentAction == "gridadd" ||
			$cadena->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $cadena;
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
		global $Security, $Language, $cadena;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $cadena;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$cadena->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$cadena->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $cadena->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$cadena->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$cadena->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$cadena->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $cadena;
		$cadena->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$cadena->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $cadena;

		// Call Recordset Selecting event
		$cadena->Recordset_Selecting($cadena->CurrentFilter);

		// Load List page SQL
		$sSql = $cadena->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$cadena->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $cadena;
		$sFilter = $cadena->KeyFilter();

		// Call Row Selecting event
		$cadena->Row_Selecting($sFilter);

		// Load SQL based on filter
		$cadena->CurrentFilter = $sFilter;
		$sSql = $cadena->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$cadena->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $cadena;
		$cadena->cad_cod->setDbValue($rs->fields('cad_cod'));
		$cadena->cd_pgr_cod->setDbValue($rs->fields('cd_pgr_cod'));
		$cadena->cad_nom->setDbValue($rs->fields('cad_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $cadena;

		// Initialize URLs
		$this->ViewUrl = $cadena->ViewUrl();
		$this->EditUrl = $cadena->EditUrl();
		$this->InlineEditUrl = $cadena->InlineEditUrl();
		$this->CopyUrl = $cadena->CopyUrl();
		$this->InlineCopyUrl = $cadena->InlineCopyUrl();
		$this->DeleteUrl = $cadena->DeleteUrl();

		// Call Row_Rendering event
		$cadena->Row_Rendering();

		// Common render codes for all row types
		// cad_cod

		$cadena->cad_cod->CellCssStyle = ""; $cadena->cad_cod->CellCssClass = "";
		$cadena->cad_cod->CellAttrs = array(); $cadena->cad_cod->ViewAttrs = array(); $cadena->cad_cod->EditAttrs = array();

		// cd_pgr_cod
		$cadena->cd_pgr_cod->CellCssStyle = ""; $cadena->cd_pgr_cod->CellCssClass = "";
		$cadena->cd_pgr_cod->CellAttrs = array(); $cadena->cd_pgr_cod->ViewAttrs = array(); $cadena->cd_pgr_cod->EditAttrs = array();

		// cad_nom
		$cadena->cad_nom->CellCssStyle = ""; $cadena->cad_nom->CellCssClass = "";
		$cadena->cad_nom->CellAttrs = array(); $cadena->cad_nom->ViewAttrs = array(); $cadena->cad_nom->EditAttrs = array();
		if ($cadena->RowType == EW_ROWTYPE_VIEW) { // View row

			// cad_cod
			$cadena->cad_cod->ViewValue = $cadena->cad_cod->CurrentValue;
			$cadena->cad_cod->CssStyle = "";
			$cadena->cad_cod->CssClass = "";
			$cadena->cad_cod->ViewCustomAttributes = "";

			// cd_pgr_cod
			if (strval($cadena->cd_pgr_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pgr_cod` = " . ew_AdjustSql($cadena->cd_pgr_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pgr_nom` FROM `programa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$cadena->cd_pgr_cod->ViewValue = $rswrk->fields('pgr_nom');
					$rswrk->Close();
				} else {
					$cadena->cd_pgr_cod->ViewValue = $cadena->cd_pgr_cod->CurrentValue;
				}
			} else {
				$cadena->cd_pgr_cod->ViewValue = NULL;
			}
			$cadena->cd_pgr_cod->CssStyle = "";
			$cadena->cd_pgr_cod->CssClass = "";
			$cadena->cd_pgr_cod->ViewCustomAttributes = "";

			// cad_nom
			$cadena->cad_nom->ViewValue = $cadena->cad_nom->CurrentValue;
			$cadena->cad_nom->CssStyle = "";
			$cadena->cad_nom->CssClass = "";
			$cadena->cad_nom->ViewCustomAttributes = "";

			// cad_cod
			$cadena->cad_cod->HrefValue = "";
			$cadena->cad_cod->TooltipValue = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->HrefValue = "";
			$cadena->cd_pgr_cod->TooltipValue = "";

			// cad_nom
			$cadena->cad_nom->HrefValue = "";
			$cadena->cad_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($cadena->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$cadena->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $cadena;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $cadena->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($cadena->ExportAll) {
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
		if ($cadena->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($cadena, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($cadena->cad_cod);
				$ExportDoc->ExportCaption($cadena->cd_pgr_cod);
				$ExportDoc->ExportCaption($cadena->cad_nom);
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
				$cadena->CssClass = "";
				$cadena->CssStyle = "";
				$cadena->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($cadena->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('cad_cod', $cadena->cad_cod->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
					$XmlDoc->AddField('cd_pgr_cod', $cadena->cd_pgr_cod->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
					$XmlDoc->AddField('cad_nom', $cadena->cad_nom->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($cadena->cad_cod);
					$ExportDoc->ExportField($cadena->cd_pgr_cod);
					$ExportDoc->ExportField($cadena->cad_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($cadena->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($cadena->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($cadena->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($cadena->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($cadena->ExportReturnUrl());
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
