<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_categoriainfo.php" ?>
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
$contacto_categoria_list = new ccontacto_categoria_list();
$Page =& $contacto_categoria_list;

// Page init
$contacto_categoria_list->Page_Init();

// Page main
$contacto_categoria_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($contacto_categoria->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_categoria_list = new ew_Page("contacto_categoria_list");

// page properties
contacto_categoria_list.PageID = "list"; // page ID
contacto_categoria_list.FormID = "fcontacto_categorialist"; // form ID
var EW_PAGE_ID = contacto_categoria_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_categoria_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_categoria_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_categoria_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($contacto_categoria->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$contacto_categoria_list->lTotalRecs = $contacto_categoria->SelectRecordCount();
	} else {
		if ($rs = $contacto_categoria_list->LoadRecordset())
			$contacto_categoria_list->lTotalRecs = $rs->RecordCount();
	}
	$contacto_categoria_list->lStartRec = 1;
	if ($contacto_categoria_list->lDisplayRecs <= 0 || ($contacto_categoria->Export <> "" && $contacto_categoria->ExportAll)) // Display all records
		$contacto_categoria_list->lDisplayRecs = $contacto_categoria_list->lTotalRecs;
	if (!($contacto_categoria->Export <> "" && $contacto_categoria->ExportAll))
		$contacto_categoria_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $contacto_categoria_list->LoadRecordset($contacto_categoria_list->lStartRec-1, $contacto_categoria_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_categoria->TableCaption() ?>
<?php if ($contacto_categoria->Export == "" && $contacto_categoria->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $contacto_categoria_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_categoria_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_categoria_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_categoria_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($contacto_categoria->Export == "" && $contacto_categoria->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(contacto_categoria_list);" style="text-decoration: none;"><img id="contacto_categoria_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="contacto_categoria_list_SearchPanel">
<form name="fcontacto_categorialistsrch" id="fcontacto_categorialistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="contacto_categoria">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($contacto_categoria->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $contacto_categoria_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($contacto_categoria->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($contacto_categoria->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($contacto_categoria->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_categoria_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fcontacto_categorialist" id="fcontacto_categorialist" class="ewForm" action="" method="post">
<div id="gmp_contacto_categoria" class="ewGridMiddlePanel">
<?php if ($contacto_categoria_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $contacto_categoria->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$contacto_categoria_list->RenderListOptions();

// Render list options (header, left)
$contacto_categoria_list->ListOptions->Render("header", "left");
?>
<?php if ($contacto_categoria->cca_cod->Visible) { // cca_cod ?>
	<?php if ($contacto_categoria->SortUrl($contacto_categoria->cca_cod) == "") { ?>
		<td><?php echo $contacto_categoria->cca_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_categoria->SortUrl($contacto_categoria->cca_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_categoria->cca_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($contacto_categoria->cca_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_categoria->cca_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($contacto_categoria->cca_nom->Visible) { // cca_nom ?>
	<?php if ($contacto_categoria->SortUrl($contacto_categoria->cca_nom) == "") { ?>
		<td><?php echo $contacto_categoria->cca_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_categoria->SortUrl($contacto_categoria->cca_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_categoria->cca_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($contacto_categoria->cca_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_categoria->cca_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($contacto_categoria->cca_des->Visible) { // cca_des ?>
	<?php if ($contacto_categoria->SortUrl($contacto_categoria->cca_des) == "") { ?>
		<td><?php echo $contacto_categoria->cca_des->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_categoria->SortUrl($contacto_categoria->cca_des) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_categoria->cca_des->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($contacto_categoria->cca_des->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_categoria->cca_des->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$contacto_categoria_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($contacto_categoria->ExportAll && $contacto_categoria->Export <> "") {
	$contacto_categoria_list->lStopRec = $contacto_categoria_list->lTotalRecs;
} else {
	$contacto_categoria_list->lStopRec = $contacto_categoria_list->lStartRec + $contacto_categoria_list->lDisplayRecs - 1; // Set the last record to display
}
$contacto_categoria_list->lRecCount = $contacto_categoria_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $contacto_categoria_list->lStartRec > 1)
		$rs->Move($contacto_categoria_list->lStartRec - 1);
}

// Initialize aggregate
$contacto_categoria->RowType = EW_ROWTYPE_AGGREGATEINIT;
$contacto_categoria_list->RenderRow();
$contacto_categoria_list->lRowCnt = 0;
while (($contacto_categoria->CurrentAction == "gridadd" || !$rs->EOF) &&
	$contacto_categoria_list->lRecCount < $contacto_categoria_list->lStopRec) {
	$contacto_categoria_list->lRecCount++;
	if (intval($contacto_categoria_list->lRecCount) >= intval($contacto_categoria_list->lStartRec)) {
		$contacto_categoria_list->lRowCnt++;

	// Init row class and style
	$contacto_categoria->CssClass = "";
	$contacto_categoria->CssStyle = "";
	$contacto_categoria->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($contacto_categoria->CurrentAction == "gridadd") {
		$contacto_categoria_list->LoadDefaultValues(); // Load default values
	} else {
		$contacto_categoria_list->LoadRowValues($rs); // Load row values
	}
	$contacto_categoria->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$contacto_categoria_list->RenderRow();

	// Render list options
	$contacto_categoria_list->RenderListOptions();
?>
	<tr<?php echo $contacto_categoria->RowAttributes() ?>>
<?php

// Render list options (body, left)
$contacto_categoria_list->ListOptions->Render("body", "left");
?>
	<?php if ($contacto_categoria->cca_cod->Visible) { // cca_cod ?>
		<td<?php echo $contacto_categoria->cca_cod->CellAttributes() ?>>
<div<?php echo $contacto_categoria->cca_cod->ViewAttributes() ?>><?php echo $contacto_categoria->cca_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($contacto_categoria->cca_nom->Visible) { // cca_nom ?>
		<td<?php echo $contacto_categoria->cca_nom->CellAttributes() ?>>
<div<?php echo $contacto_categoria->cca_nom->ViewAttributes() ?>><?php echo $contacto_categoria->cca_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($contacto_categoria->cca_des->Visible) { // cca_des ?>
		<td<?php echo $contacto_categoria->cca_des->CellAttributes() ?>>
<div<?php echo $contacto_categoria->cca_des->ViewAttributes() ?>><?php echo $contacto_categoria->cca_des->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$contacto_categoria_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($contacto_categoria->CurrentAction <> "gridadd")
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
<?php if ($contacto_categoria->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($contacto_categoria->CurrentAction <> "gridadd" && $contacto_categoria->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($contacto_categoria_list->Pager)) $contacto_categoria_list->Pager = new cPrevNextPager($contacto_categoria_list->lStartRec, $contacto_categoria_list->lDisplayRecs, $contacto_categoria_list->lTotalRecs) ?>
<?php if ($contacto_categoria_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($contacto_categoria_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_categoria_list->PageUrl() ?>start=<?php echo $contacto_categoria_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($contacto_categoria_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_categoria_list->PageUrl() ?>start=<?php echo $contacto_categoria_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $contacto_categoria_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($contacto_categoria_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_categoria_list->PageUrl() ?>start=<?php echo $contacto_categoria_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($contacto_categoria_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_categoria_list->PageUrl() ?>start=<?php echo $contacto_categoria_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $contacto_categoria_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $contacto_categoria_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $contacto_categoria_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $contacto_categoria_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($contacto_categoria_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($contacto_categoria_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="contacto_categoria">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($contacto_categoria_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($contacto_categoria_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($contacto_categoria_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($contacto_categoria->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($contacto_categoria_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $contacto_categoria_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($contacto_categoria->Export == "" && $contacto_categoria->CurrentAction == "") { ?>
<?php } ?>
<?php if ($contacto_categoria->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$contacto_categoria_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_categoria_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'contacto_categoria';

	// Page object name
	var $PageObjName = 'contacto_categoria_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_categoria;
		if ($contacto_categoria->UseTokenInUrl) $PageUrl .= "t=" . $contacto_categoria->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_categoria;
		if ($contacto_categoria->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_categoria->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_categoria->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_categoria_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_categoria)
		$GLOBALS["contacto_categoria"] = new ccontacto_categoria();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["contacto_categoria"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "contacto_categoriadelete.php";
		$this->MultiUpdateUrl = "contacto_categoriaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_categoria', TRUE);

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
		global $contacto_categoria;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$contacto_categoria->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$contacto_categoria->Export = $_POST["exporttype"];
		} else {
			$contacto_categoria->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $contacto_categoria->Export; // Get export parameter, used in header
		$gsExportFile = $contacto_categoria->TableVar; // Get export file, used in header
		if ($contacto_categoria->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($contacto_categoria->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $contacto_categoria;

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
			$contacto_categoria->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($contacto_categoria->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $contacto_categoria->getRecordsPerPage(); // Restore from Session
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
		$contacto_categoria->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$contacto_categoria->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$contacto_categoria->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $contacto_categoria->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$contacto_categoria->setSessionWhere($sFilter);
		$contacto_categoria->CurrentFilter = "";

		// Export data only
		if (in_array($contacto_categoria->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($contacto_categoria->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $contacto_categoria;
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
			$contacto_categoria->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$contacto_categoria->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $contacto_categoria;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $contacto_categoria->cca_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $contacto_categoria->cca_des, $Keyword);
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
		global $Security, $contacto_categoria;
		$sSearchStr = "";
		$sSearchKeyword = $contacto_categoria->BasicSearchKeyword;
		$sSearchType = $contacto_categoria->BasicSearchType;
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
			$contacto_categoria->setSessionBasicSearchKeyword($sSearchKeyword);
			$contacto_categoria->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $contacto_categoria;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$contacto_categoria->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $contacto_categoria;
		$contacto_categoria->setSessionBasicSearchKeyword("");
		$contacto_categoria->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $contacto_categoria;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$contacto_categoria->BasicSearchKeyword = $contacto_categoria->getSessionBasicSearchKeyword();
			$contacto_categoria->BasicSearchType = $contacto_categoria->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $contacto_categoria;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$contacto_categoria->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$contacto_categoria->CurrentOrderType = @$_GET["ordertype"];
			$contacto_categoria->UpdateSort($contacto_categoria->cca_cod); // cca_cod
			$contacto_categoria->UpdateSort($contacto_categoria->cca_nom); // cca_nom
			$contacto_categoria->UpdateSort($contacto_categoria->cca_des); // cca_des
			$contacto_categoria->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $contacto_categoria;
		$sOrderBy = $contacto_categoria->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($contacto_categoria->SqlOrderBy() <> "") {
				$sOrderBy = $contacto_categoria->SqlOrderBy();
				$contacto_categoria->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $contacto_categoria;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$contacto_categoria->setSessionOrderBy($sOrderBy);
				$contacto_categoria->cca_cod->setSort("");
				$contacto_categoria->cca_nom->setSort("");
				$contacto_categoria->cca_des->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$contacto_categoria->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $contacto_categoria;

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
		if ($contacto_categoria->Export <> "" ||
			$contacto_categoria->CurrentAction == "gridadd" ||
			$contacto_categoria->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $contacto_categoria;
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
		global $Security, $Language, $contacto_categoria;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $contacto_categoria;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$contacto_categoria->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$contacto_categoria->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $contacto_categoria->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$contacto_categoria->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$contacto_categoria->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$contacto_categoria->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $contacto_categoria;
		$contacto_categoria->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$contacto_categoria->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_categoria;

		// Call Recordset Selecting event
		$contacto_categoria->Recordset_Selecting($contacto_categoria->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_categoria->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_categoria->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_categoria;
		$sFilter = $contacto_categoria->KeyFilter();

		// Call Row Selecting event
		$contacto_categoria->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_categoria->CurrentFilter = $sFilter;
		$sSql = $contacto_categoria->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_categoria->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_categoria;
		$contacto_categoria->cca_cod->setDbValue($rs->fields('cca_cod'));
		$contacto_categoria->cca_nom->setDbValue($rs->fields('cca_nom'));
		$contacto_categoria->cca_des->setDbValue($rs->fields('cca_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_categoria;

		// Initialize URLs
		$this->ViewUrl = $contacto_categoria->ViewUrl();
		$this->EditUrl = $contacto_categoria->EditUrl();
		$this->InlineEditUrl = $contacto_categoria->InlineEditUrl();
		$this->CopyUrl = $contacto_categoria->CopyUrl();
		$this->InlineCopyUrl = $contacto_categoria->InlineCopyUrl();
		$this->DeleteUrl = $contacto_categoria->DeleteUrl();

		// Call Row_Rendering event
		$contacto_categoria->Row_Rendering();

		// Common render codes for all row types
		// cca_cod

		$contacto_categoria->cca_cod->CellCssStyle = ""; $contacto_categoria->cca_cod->CellCssClass = "";
		$contacto_categoria->cca_cod->CellAttrs = array(); $contacto_categoria->cca_cod->ViewAttrs = array(); $contacto_categoria->cca_cod->EditAttrs = array();

		// cca_nom
		$contacto_categoria->cca_nom->CellCssStyle = ""; $contacto_categoria->cca_nom->CellCssClass = "";
		$contacto_categoria->cca_nom->CellAttrs = array(); $contacto_categoria->cca_nom->ViewAttrs = array(); $contacto_categoria->cca_nom->EditAttrs = array();

		// cca_des
		$contacto_categoria->cca_des->CellCssStyle = ""; $contacto_categoria->cca_des->CellCssClass = "";
		$contacto_categoria->cca_des->CellAttrs = array(); $contacto_categoria->cca_des->ViewAttrs = array(); $contacto_categoria->cca_des->EditAttrs = array();
		if ($contacto_categoria->RowType == EW_ROWTYPE_VIEW) { // View row

			// cca_cod
			$contacto_categoria->cca_cod->ViewValue = $contacto_categoria->cca_cod->CurrentValue;
			$contacto_categoria->cca_cod->CssStyle = "";
			$contacto_categoria->cca_cod->CssClass = "";
			$contacto_categoria->cca_cod->ViewCustomAttributes = "";

			// cca_nom
			$contacto_categoria->cca_nom->ViewValue = $contacto_categoria->cca_nom->CurrentValue;
			$contacto_categoria->cca_nom->CssStyle = "";
			$contacto_categoria->cca_nom->CssClass = "";
			$contacto_categoria->cca_nom->ViewCustomAttributes = "";

			// cca_des
			$contacto_categoria->cca_des->ViewValue = $contacto_categoria->cca_des->CurrentValue;
			$contacto_categoria->cca_des->CssStyle = "";
			$contacto_categoria->cca_des->CssClass = "";
			$contacto_categoria->cca_des->ViewCustomAttributes = "";

			// cca_cod
			$contacto_categoria->cca_cod->HrefValue = "";
			$contacto_categoria->cca_cod->TooltipValue = "";

			// cca_nom
			$contacto_categoria->cca_nom->HrefValue = "";
			$contacto_categoria->cca_nom->TooltipValue = "";

			// cca_des
			$contacto_categoria->cca_des->HrefValue = "";
			$contacto_categoria->cca_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_categoria->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_categoria->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $contacto_categoria;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $contacto_categoria->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($contacto_categoria->ExportAll) {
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
		if ($contacto_categoria->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($contacto_categoria, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($contacto_categoria->cca_cod);
				$ExportDoc->ExportCaption($contacto_categoria->cca_nom);
				$ExportDoc->ExportCaption($contacto_categoria->cca_des);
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
				$contacto_categoria->CssClass = "";
				$contacto_categoria->CssStyle = "";
				$contacto_categoria->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($contacto_categoria->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('cca_cod', $contacto_categoria->cca_cod->ExportValue($contacto_categoria->Export, $contacto_categoria->ExportOriginalValue));
					$XmlDoc->AddField('cca_nom', $contacto_categoria->cca_nom->ExportValue($contacto_categoria->Export, $contacto_categoria->ExportOriginalValue));
					$XmlDoc->AddField('cca_des', $contacto_categoria->cca_des->ExportValue($contacto_categoria->Export, $contacto_categoria->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($contacto_categoria->cca_cod);
					$ExportDoc->ExportField($contacto_categoria->cca_nom);
					$ExportDoc->ExportField($contacto_categoria->cca_des);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($contacto_categoria->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($contacto_categoria->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($contacto_categoria->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($contacto_categoria->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($contacto_categoria->ExportReturnUrl());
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
