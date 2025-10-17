<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "subestadoinfo.php" ?>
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
$subestado_delete = new csubestado_delete();
$Page =& $subestado_delete;

// Page init
$subestado_delete->Page_Init();

// Page main
$subestado_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var subestado_delete = new ew_Page("subestado_delete");

// page properties
subestado_delete.PageID = "delete"; // page ID
subestado_delete.FormID = "fsubestadodelete"; // form ID
var EW_PAGE_ID = subestado_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
subestado_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
subestado_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
subestado_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $subestado_delete->LoadRecordset())
	$subestado_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($subestado_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$subestado_delete->Page_Terminate("subestadolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $subestado->TableCaption() ?><br><br>
<a href="<?php echo $subestado->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$subestado_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="subestado">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($subestado_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $subestado->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $subestado->sub_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $subestado->sub_sta->FldCaption() ?></td>
		<td valign="top"><?php echo $subestado->sub_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$subestado_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$subestado_delete->lRecCnt++;

	// Set row properties
	$subestado->CssClass = "";
	$subestado->CssStyle = "";
	$subestado->RowAttrs = array();
	$subestado->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$subestado_delete->LoadRowValues($rs);

	// Render row
	$subestado_delete->RenderRow();
?>
	<tr<?php echo $subestado->RowAttributes() ?>>
		<td<?php echo $subestado->sub_cod->CellAttributes() ?>>
<div<?php echo $subestado->sub_cod->ViewAttributes() ?>><?php echo $subestado->sub_cod->ListViewValue() ?></div></td>
		<td<?php echo $subestado->sub_sta->CellAttributes() ?>>
<div<?php echo $subestado->sub_sta->ViewAttributes() ?>><?php echo $subestado->sub_sta->ListViewValue() ?></div></td>
		<td<?php echo $subestado->sub_nom->CellAttributes() ?>>
<div<?php echo $subestado->sub_nom->ViewAttributes() ?>><?php echo $subestado->sub_nom->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$subestado_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class csubestado_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'subestado';

	// Page object name
	var $PageObjName = 'subestado_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $subestado;
		if ($subestado->UseTokenInUrl) $PageUrl .= "t=" . $subestado->TableVar . "&"; // Add page token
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
		global $objForm, $subestado;
		if ($subestado->UseTokenInUrl) {
			if ($objForm)
				return ($subestado->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($subestado->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function csubestado_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (subestado)
		$GLOBALS["subestado"] = new csubestado();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'subestado', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $subestado;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $subestado;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["sub_cod"] <> "") {
			$subestado->sub_cod->setQueryStringValue($_GET["sub_cod"]);
			if (!is_numeric($subestado->sub_cod->QueryStringValue))
				$this->Page_Terminate("subestadolist.php"); // Prevent SQL injection, exit
			$sKey .= $subestado->sub_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("subestadolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("subestadolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`sub_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in subestado class, subestadoinfo.php

		$subestado->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$subestado->CurrentAction = $_POST["a_delete"];
		} else {
			$subestado->CurrentAction = "I"; // Display record
		}
		switch ($subestado->CurrentAction) {
			case "D": // Delete
				$subestado->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($subestado->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $subestado;
		$DeleteRows = TRUE;
		$sWrkFilter = $subestado->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in subestado class, subestadoinfo.php

		$subestado->CurrentFilter = $sWrkFilter;
		$sSql = $subestado->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $subestado->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['sub_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($subestado->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($subestado->CancelMessage <> "") {
				$this->setMessage($subestado->CancelMessage);
				$subestado->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$subestado->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $subestado;

		// Call Recordset Selecting event
		$subestado->Recordset_Selecting($subestado->CurrentFilter);

		// Load List page SQL
		$sSql = $subestado->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$subestado->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $subestado;
		$sFilter = $subestado->KeyFilter();

		// Call Row Selecting event
		$subestado->Row_Selecting($sFilter);

		// Load SQL based on filter
		$subestado->CurrentFilter = $sFilter;
		$sSql = $subestado->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$subestado->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $subestado;
		$subestado->sub_cod->setDbValue($rs->fields('sub_cod'));
		$subestado->sub_sta->setDbValue($rs->fields('sub_sta'));
		$subestado->sub_nom->setDbValue($rs->fields('sub_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $subestado;

		// Initialize URLs
		// Call Row_Rendering event

		$subestado->Row_Rendering();

		// Common render codes for all row types
		// sub_cod

		$subestado->sub_cod->CellCssStyle = ""; $subestado->sub_cod->CellCssClass = "";
		$subestado->sub_cod->CellAttrs = array(); $subestado->sub_cod->ViewAttrs = array(); $subestado->sub_cod->EditAttrs = array();

		// sub_sta
		$subestado->sub_sta->CellCssStyle = ""; $subestado->sub_sta->CellCssClass = "";
		$subestado->sub_sta->CellAttrs = array(); $subestado->sub_sta->ViewAttrs = array(); $subestado->sub_sta->EditAttrs = array();

		// sub_nom
		$subestado->sub_nom->CellCssStyle = ""; $subestado->sub_nom->CellCssClass = "";
		$subestado->sub_nom->CellAttrs = array(); $subestado->sub_nom->ViewAttrs = array(); $subestado->sub_nom->EditAttrs = array();
		if ($subestado->RowType == EW_ROWTYPE_VIEW) { // View row

			// sub_cod
			$subestado->sub_cod->ViewValue = $subestado->sub_cod->CurrentValue;
			$subestado->sub_cod->CssStyle = "";
			$subestado->sub_cod->CssClass = "";
			$subestado->sub_cod->ViewCustomAttributes = "";

			// sub_sta
			if (strval($subestado->sub_sta->CurrentValue) <> "") {
				switch ($subestado->sub_sta->CurrentValue) {
					case "-1":
						$subestado->sub_sta->ViewValue = "En proceso";
						break;
					case "1":
						$subestado->sub_sta->ViewValue = "Vigente";
						break;
					case "0":
						$subestado->sub_sta->ViewValue = "Concluido";
						break;
					default:
						$subestado->sub_sta->ViewValue = $subestado->sub_sta->CurrentValue;
				}
			} else {
				$subestado->sub_sta->ViewValue = NULL;
			}
			$subestado->sub_sta->CssStyle = "";
			$subestado->sub_sta->CssClass = "";
			$subestado->sub_sta->ViewCustomAttributes = "";

			// sub_nom
			$subestado->sub_nom->ViewValue = $subestado->sub_nom->CurrentValue;
			$subestado->sub_nom->CssStyle = "";
			$subestado->sub_nom->CssClass = "";
			$subestado->sub_nom->ViewCustomAttributes = "";

			// sub_cod
			$subestado->sub_cod->HrefValue = "";
			$subestado->sub_cod->TooltipValue = "";

			// sub_sta
			$subestado->sub_sta->HrefValue = "";
			$subestado->sub_sta->TooltipValue = "";

			// sub_nom
			$subestado->sub_nom->HrefValue = "";
			$subestado->sub_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($subestado->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$subestado->Row_Rendered();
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
}
?>
